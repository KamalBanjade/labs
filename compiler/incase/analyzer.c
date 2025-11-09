#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <ctype.h>

const char *keywords[] = {
    "int", "return", "main", "if", "else", "while", "for", "float"
};

const char *operators = "+-*/=<>";

int isKeyword(char *word) {
    for (int i = 0; i < sizeof(keywords)/sizeof(keywords[0]); i++) {
        if (strcmp(keywords[i], word) == 0)
            return 1;
    }
    return 0;
}

int isOperator(char ch) {
    return strchr(operators, ch) != NULL;
}

int isValidIdentifier(char *word) {
    if (!isalpha(word[0]) && word[0] != '_')
        return 0;
    for (int i = 1; word[i]; i++) {
        if (!isalnum(word[i]) && word[i] != '_')
            return 0;
    }
    return 1;
}

int main() {
    FILE *fp = fopen("sample.c", "r");
    if (!fp) {
        printf("Unable to open file.\n");
        return 1;
    }

    char ch, buffer[50];
    int idx = 0;

    printf("Lexical Analysis Output:\n\n");

    while ((ch = fgetc(fp)) != EOF) {
        if (isalnum(ch) || ch == '_') {
            buffer[idx++] = ch;
        } else {
            if (idx > 0) {
                buffer[idx] = '\0';

                if (isKeyword(buffer))
                    printf("'%s' => Keyword\n", buffer);
                else if (isValidIdentifier(buffer))
                    printf("'%s' => Identifier\n", buffer);

                idx = 0;
            }

            if (isOperator(ch)) {
                printf("'%c' => Operator\n", ch);
            }
        }
    }

    fclose(fp);
    return 0;
}
