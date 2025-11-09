#include <stdio.h>
#include <string.h>
#include <stdbool.h>
#include <stdlib.h>

#define MAX_STATES 10
#define MAX_TRANSITIONS 50
#define MAX_ALPHABETS 10
#define MAX_DFA_STATES 100

typedef struct {
    char currentState;
    char inputSymbol;
    char nextState;
} Transition;

typedef struct {
    char states[MAX_STATES];
    int count;
} StateSet;

typedef struct {
    char name; // A, B, C,...
    StateSet nfaStates;
    bool verified;
} DfaState;

Transition nfaTransitions[MAX_TRANSITIONS];
int transitionCount = 0;
char inputAlphabet[MAX_ALPHABETS];
int alphabetCount = 0;
char startState;
char finalStates[MAX_STATES];
int finalCount = 0;
DfaState dfaStates[MAX_DFA_STATES];
int dfaCount = 0;
int dfaNameIndex = 0;

void addToStateSet(StateSet *set, char state) {
    for (int i = 0; i < set->count; i++) {
        if (set->states[i] == state)
            return;
    }
    set->states[set->count++] = state;
    // Sort states for consistent comparison
    for (int i = set->count - 1; i > 0 && set->states[i] < set->states[i-1]; i--) {
        char temp = set->states[i];
        set->states[i] = set->states[i-1];
        set->states[i-1] = temp;
    }
}

void copyStateSet(StateSet *dest, StateSet *src) {
    dest->count = 0;
    for (int i = 0; i < src->count; i++) {
       addToStateSet(dest, src->states[i]);
    }
}

bool isEqual(StateSet *a, StateSet *b) {
    if (a->count != b->count)
        return false;
    for (int i = 0; i < a->count; i++) {
        if (a->states[i] != b->states[i])
            return false;
    }
    return true;
}

StateSet eClosure(StateSet states) {
    StateSet result;
    result.count = 0;

    for (int i = 0; i < states.count; i++) {
        addToStateSet(&result, states.states[i]);
    }

    bool changed = true;
    while (changed) {
        changed = false;
        for (int i = 0; i < result.count; i++) {
            char state = result.states[i];
            for (int j = 0; j < transitionCount; j++) {
                if (nfaTransitions[j].currentState == state && nfaTransitions[j].inputSymbol == 'e') {
                    char next = nfaTransitions[j].nextState;
                    bool exists = false;
                    for (int k = 0; k < result.count; k++) {
                        if (result.states[k] == next) {
                            exists = true;
                            break;
                        }
                    }
                    if (!exists) {
                        addToStateSet(&result, next);
                        changed = true;
                    }
                }
            }
        }
    }

    return result;
}

StateSet move(StateSet states, char input) {
    StateSet result;
    result.count = 0;

    for (int i = 0; i < states.count; i++) {
        char state = states.states[i];
        for (int j = 0; j < transitionCount; j++) {
            if (nfaTransitions[j].currentState == state && nfaTransitions[j].inputSymbol == input) {
                addToStateSet(&result, nfaTransitions[j].nextState);
            }
        }
    }
    return result;
}

int getDfaStateIndex(StateSet *set) {
    for (int i = 0; i < dfaCount; i++) {
        if (isEqual(&dfaStates[i].nfaStates, set))
            return i;
    }
    return -1;
}

void printSet(StateSet set) {
    printf("{");
    for (int i = 0; i < set.count; i++) {
        printf("%c", set.states[i]);
        if (i != set.count - 1)
            printf(",");
    }
    printf("}");
}

bool isValidSymbol(char symbol) {
    for (int i = 0; i < alphabetCount; i++) {
        if (inputAlphabet[i] == symbol)
            return true;
    }
    return symbol == 'e';
}

int main() {
    // Initialize dfaStates
    for (int i = 0; i < MAX_DFA_STATES; i++) {
        dfaStates[i].nfaStates.count = 0;
        dfaStates[i].verified = false;
    }

    // Example NFA
    nfaTransitions[0] = (Transition){'0', 'e', '1'};
    nfaTransitions[1] = (Transition){'0', 'e', '2'};
    nfaTransitions[2] = (Transition){'1', 'a', '1'};
    nfaTransitions[3] = (Transition){'1', 'a', '3'};
    nfaTransitions[4] = (Transition){'2', 'b', '2'};
    nfaTransitions[5] = (Transition){'2', 'b', '3'};
    nfaTransitions[6] = (Transition){'3', 'a', '4'};
    nfaTransitions[7] = (Transition){'3', 'b', '4'};
    transitionCount = 8;

    startState = '0';
    finalStates[0] = '4';
    finalCount = 1;

    inputAlphabet[0] = 'a';
    inputAlphabet[1] = 'b';
    alphabetCount = 2;
        // Show NFA input
    printf("=== Input ε-NFA ===\n");
    printf("Start State: %c\n", startState);
    
    printf("Final State(s): ");
    for (int i = 0; i < finalCount; i++) {
        printf("%c ", finalStates[i]);
    }
    printf("\n");

    printf("Input Alphabet: ");
    for (int i = 0; i < alphabetCount; i++) {
        printf("%c ", inputAlphabet[i]);
    }
    printf("\n");

    printf("Transitions:\n");
    for (int i = 0; i < transitionCount; i++) {
        printf("  %c -- %c --> %c\n",
               nfaTransitions[i].currentState,
               nfaTransitions[i].inputSymbol,
               nfaTransitions[i].nextState);
    }

    printf("\n");


    // Validate input
    for (int i = 0; i < transitionCount; i++) {
        if (!isValidSymbol(nfaTransitions[i].inputSymbol)) {
            printf("Error: Invalid input symbol '%c' in transition\n", nfaTransitions[i].inputSymbol);
            return 1;
        }
    }

    // Initial DFA state
    StateSet startSet;
    startSet.count = 0;
    addToStateSet(&startSet, startState);
    startSet = eClosure(startSet);

    if (dfaCount >= MAX_DFA_STATES) {
        printf("Error: DFA state limit exceeded\n");
        return 1;
    }

    dfaStates[0].name = 'A';
    copyStateSet(&dfaStates[0].nfaStates, &startSet);
    dfaStates[0].verified = false;
    dfaCount = 1;
    dfaNameIndex = 1;

    printf("DFA Transitions:\n");

    for (int i = 0; i < dfaCount; i++) {
        if (dfaStates[i].verified)
            continue;

        dfaStates[i].verified = true;

        for (int a = 0; a < alphabetCount; a++) {
            char symbol = inputAlphabet[a];

            StateSet moveSet = move(dfaStates[i].nfaStates, symbol);
            StateSet closureSet = eClosure(moveSet);

        if (closureSet.count == 0)
                continue;

            int index = getDfaStateIndex(&closureSet);
            char destName;
            if (index == -1) {
                if (dfaCount >= MAX_DFA_STATES) {
                    printf("Error: DFA state limit exceeded\n");
                    return 1;
                }
                // New DFA state
                destName = 'A' + dfaNameIndex++;
                dfaStates[dfaCount].name = destName;
                copyStateSet(&dfaStates[dfaCount].nfaStates, &closureSet);
                dfaStates[dfaCount].verified = false;
                dfaCount++;
            } else {
                destName = dfaStates[index].name;
            }

            printf("%c -- %c --> %c  (NFA states: ", dfaStates[i].name, symbol, destName);
            printSet(closureSet);
            printf(")\n");
        }
    }

    // Print final DFA states
    printf("\nDFA Final States: ");
    bool hasFinal = false;
    for (int i = 0; i < dfaCount; i++) {
        for (int j = 0; j < finalCount; j++) {
            for (int k = 0; k < dfaStates[i].nfaStates.count; k++) {
                if (dfaStates[i].nfaStates.states[k] == finalStates[j]) {
                    printf("%c ", dfaStates[i].name);
                    hasFinal = true;
                    break;
                }
            }
        }
    }
    if (!hasFinal) {
        printf("None");
    }
    printf("\n");

    return 0;
}