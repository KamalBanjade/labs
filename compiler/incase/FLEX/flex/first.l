%{
#include <stdio.h>
#include <string.h>

char *keywords[] = {"int", "float", "if", "else", "while", "for", "return"};
int isKeyword(char *word) {
    for (int i = 0; i < sizeof(keywords)/sizeof(keywords[0]); i++) {
        if (strcmp(word, keywords[i]) == 0)
            return 1;
    }
    return 0;
}
%}

%option noyywrap

%%
[ \t\n]+                ; // Ignore whitespace

[+\-*/=(){}\[\];,]      { printf("Operator: %s\n", yytext); }

[0-9]+                  { printf("Number: %s\n", yytext); }

[a-zA-Z_][a-zA-Z0-9_]*  {
                          if (isKeyword(yytext))
                              printf("Keyword: %s\n", yytext);
                          else
                              printf("Identifier: %s\n", yytext);
                        }

.                       { printf("Unknown: %s\n", yytext); }
%%

int main() {
    yylex();
    return 0;
}
