%{
#include <stdio.h>
#include <stdlib.h>
#include <ctype.h>

// Declare function prototypes
int yylex(void);
void yyerror(const char *s);
%}

/* Tokens */
%token ID PLUS MINUS LPAREN RPAREN

%%
/* Grammar */
expr:
      term
    | expr PLUS term
    | expr MINUS term
    ;

term:
      ID
    | LPAREN expr RPAREN
    ;
%%

/* -------- Lexer (yylex) -------- */
int yylex(void) {
    int c;

    // Skip whitespace
    while ((c = getchar()) == ' ' || c == '\t')
        ;

    if (isalpha(c)) return ID;       // single letter identifier
    if (c == '+') return PLUS;
    if (c == '-') return MINUS;
    if (c == '(') return LPAREN;
    if (c == ')') return RPAREN;
    if (c == '\n' || c == EOF) return 0; // end of input

    return c; // invalid char
}

/* -------- Error Handler -------- */
void yyerror(const char *s) {
    fprintf(stderr, "Syntax Error: %s\n", s);
}

/* -------- Main -------- */
int main(void) {
    printf("Enter expression: ");
    if (yyparse() == 0)
        printf("Valid Expression!\n");
    else
        printf("Invalid Expression!\n");
    return 0;
}
