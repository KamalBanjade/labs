#include <stdio.h>
#include <string.h>

int isAcceptedByDFA(const char *s) {
    int state = 0; // q0
    for (size_t i = 0; i < strlen(s); ++i) {
        char ch = s[i];
        if (state == 0) {
            if (ch == 'a' || ch == 'b') {
                // stay in q0
            } else if (ch == 'c') {
                state = 1; // q1
            } else {
                return 0; // invalid char -> reject
            }
        } else { // state == 1
            // no character allowed after 'c'
            return 0;
        }
    }
    return state == 1; // accept only if ended in q1
}

int main() {
    char input[1001];
    printf("Enter a string (only a, b, c): ");
    if (scanf("%1000s", input) != 1) return 0;

    if (isAcceptedByDFA(input))
        puts("Accepted");
    else
        puts("Rejected");

    return 0;
}
