#include <stdio.h>
#include <ctype.h>
#include <string.h>

int isKeyword(char *word) {
    const char *keywords[] = {
        "int", "return", "if", "else", "for", "while",
        "do", "switch", "case", "break", "continue", "main", "printf", "include"
    };
    int n = sizeof(keywords) / sizeof(keywords[0]);
    for (int i = 0; i < n; i++) {
        if (strcmp(word, keywords[i]) == 0)
            return 1;
    }
    return 0;
}

int main() {
    FILE *fp;
    char ch, buffer[50];
    int i = 0;

    fp = fopen("lex-test-17.c", "r");
    if (fp == NULL) {
        printf("Error: Cannot open source file.\n");
        return 1;
    }

    printf("Tokens found in lex-test-12345.c:\n\n");

    while ((ch = fgetc(fp)) != EOF) {
        if (isalnum(ch) || ch == '_') {
            buffer[i++] = ch;
        } else if ((ch == ' ' || ch == '\n' || ch == '\t' || ispunct(ch)) && i > 0) {
            buffer[i] = '\0';
            i = 0;

            if (isKeyword(buffer))
                printf("<KEYWORD, %s>\n", buffer);
            else if (isalpha(buffer[0]) || buffer[0] == '_')
                printf("<IDENTIFIER, %s>\n", buffer);
            else
                printf("<NUMBER, %s>\n", buffer);
        }

        if (ispunct(ch)) {
            // Handle operators and punctuation
            switch (ch) {
                case '+': printf("<OPERATOR, +>\n"); break;
                case '-': printf("<OPERATOR, ->\n"); break;
                case '*': printf("<OPERATOR, *>\n"); break;
                case '/': printf("<OPERATOR, />\n"); break;
                case '(': printf("<DELIMITER, (>\n"); break;
                case ')': printf("<DELIMITER, )>\n"); break;
                case '{': printf("<DELIMITER, {>\n"); break;
                case '}': printf("<DELIMITER, }>\n"); break;
                case ';': printf("<DELIMITER, ;>\n"); break;
                case '#': printf("<SPECIAL, #>\n"); break;
                case '"': printf("<SPECIAL, \">\n"); break;
                case '=': printf("<OPERATOR, =>\n"); break;
                case ',': printf("<DELIMITER, ,>\n"); break;
                case '\n': break;
                default: break;
            }
        }
    }

    fclose(fp);
    return 0;
}
/*
gcc scanner.c -o scanner
./scanner
*/