#include <stdio.h>
#include <string.h>
#include <stdlib.h>

char input[100];
char output[100];
int iptr = 0;
int optr = 0;

typedef struct {
    int iptr_pos;
    int optr_pos;
    char saved_output[100];
} BacktrackPoint;

BacktrackPoint backtrack_stack[10];
int backtrack_top = -1;

void printState() {
    printf("Input: ");
    for (int i = 0; i < strlen(input); i++) {
        if (i == iptr) printf("(");
        printf("%c", input[i]);
        if (i == iptr) printf(")");
    }
    if (iptr == strlen(input)) printf("()");

    printf("; Output: ");
    for (int i = 0; i < strlen(output); i++) {
        if (i == optr) printf("(");
        printf("%c", output[i]);
        if (i == optr) printf(")");
    }
    if (optr == strlen(output)) printf("()");
    printf("\n");
}

void saveBacktrackPoint() {
    backtrack_top++;
    backtrack_stack[backtrack_top].iptr_pos = iptr;
    backtrack_stack[backtrack_top].optr_pos = optr;
    strcpy(backtrack_stack[backtrack_top].saved_output, output);
}

void restoreBacktrackPoint() {
    if (backtrack_top >= 0) {
        iptr = backtrack_stack[backtrack_top].iptr_pos;
        optr = backtrack_stack[backtrack_top].optr_pos;
        strcpy(output, backtrack_stack[backtrack_top].saved_output);
        backtrack_top--;
    }
}

void expandNonTerminal(char nt, const char *production) {
    printf("Step 2: Expanding %c with first production %c -> %s\n", nt, nt, production);

    char temp[100];
    strncpy(temp, output, optr);
    temp[optr] = '\0';
    strcat(temp, production);
    strcat(temp, &output[optr + 1]);
    strcpy(output, temp);

    printState();
}

void tryAlternativeProduction(char nt, const char *production) {
    printf("Step 7: Backtracking and trying alternative %c -> %s\n", nt, production);

    char temp[100];
    strncpy(temp, output, optr);
    temp[optr] = '\0';
    strcat(temp, production);
    strcat(temp, &output[optr + 1]);
    strcpy(output, temp);

    printState();
}

int parse() {
    printf("Step 1: Initialize\n");
    strcpy(output, "S");
    iptr = optr = 0;
    printState();

    while (1) {
        // Step 2: Expand non-terminals
        while (optr < strlen(output) && (output[optr] == 'S' || output[optr] == 'A')) {
            if (output[optr] == 'S') {
                expandNonTerminal('S', "cAd");
            } else if (output[optr] == 'A') {
                saveBacktrackPoint();
                expandNonTerminal('A', "ab");
            }
        }

        // Step 3: Match terminals
        printf("Step 3: Matching terminals\n");
        while (iptr < strlen(input) && optr < strlen(output) && input[iptr] == output[optr]) {
            iptr++;
            optr++;
            printState();
        }

        // Step 6: Success check
        if (iptr == strlen(input) && optr == strlen(output)) {
            printf("Step 6: End of string reached - SUCCESS!\n");
            return 1;
        }

        // Step 5: More non-terminals
        if (optr < strlen(output) && (output[optr] == 'S' || output[optr] == 'A')) {
            printf("Step 5: Non-terminal %c encountered, going to step 2\n", output[optr]);
            continue;
        }

        // Step 7: Mismatch handling and backtracking
        if (iptr < strlen(input) && optr < strlen(output) && input[iptr] != output[optr]) {
            printf("Step 7: Mismatch '%c' != '%c', attempting backtrack\n", input[iptr], output[optr]);

            if (backtrack_top >= 0) {
                restoreBacktrackPoint();

                if (output[optr] == 'A') {
                    tryAlternativeProduction('A', "a");
                    continue;
                } else {
                    printf("No more alternatives available\n");
                    return 0;
                }
            } else {
                printf("No backtrack points available - FAILURE\n");
                return 0;
            }
        }

        // Failure condition
        if (iptr >= strlen(input) || optr >= strlen(output)) {
            printf("Reached end without complete match - FAILURE\n");
            return 0;
        }
    }
}

int main() {
    printf("Two-Pointer Recursive Descent Parser\n");
    printf("Grammar: S -> cAd, A -> ab | a\n");

    printf("Enter input string: ");
    scanf("%s", input);
    printf("Input string: %s\n\n", input);

    if (parse()) {
        printf("\nString ACCEPTED!\n");
    } else {
        printf("\nString REJECTED!\n");
    }

    return 0;
}
