#include <stdio.h>
#include <string.h>

int isAcceptedByNFA(const char *input) {
    int current[2] = {1, 0}; // state 0 active, state 1 inactive
    int next[2];

    for (int i = 0; i < strlen(input); i++) {
        char ch = input[i];
        next[0] = next[1] = 0;

        if (current[0]) {
            if (ch == 'a' || ch == 'b')
                next[0] = 1;  // stay in q0
            else if (ch == 'c')
                next[1] = 1;  // move to q1
        }

        // q1 has no transitions
        current[0] = next[0];
        current[1] = next[1];

        // if both next states are 0, reject early
        if (!current[0] && !current[1])
            return 0;
    }

    return current[1]; // accept if q1 is active
}

int main() {
    char input[100];
    printf("Enter a string (a,b,c): ");
    scanf("%s", input);

    if (isAcceptedByNFA(input))
        printf("Accepted by NFA\n");
    else
        printf("Rejected by NFA\n");

    return 0;
}
/*
c — accepted

ac — accepted

bbac — accepted

aabbbc — accepted
*/