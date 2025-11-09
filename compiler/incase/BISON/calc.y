%{

#include <stdio.h>

#include <ctype.h> // For isdigit()



int yylex(void); // Lexer function declaration

void yyerror(char *s); // Error handler

%}



// Declare tokens (terminals)

%token NUMBER



// Operator precedence (higher precedence first)

%left '+' '-' // Left-associative

%left '*' '/' // Left-associative



%% // Grammar rules start here



/* The start symbol */

start: expr { printf("Result: %d\n", $1); }

;



/* Expression grammar */

expr: NUMBER { $$ = $1; } // Base case: a number

| expr '+' expr { $$ = $1 + $3; } // Addition

| expr '-' expr { $$ = $1 - $3; } // Subtraction

| expr '*' expr { $$ = $1 * $3; } // Multiplication

| expr '/' expr { $$ = $1 / $3; } // Division (integer)

| '(' expr ')' { $$ = $2; } // Parentheses

;



%% // Grammar rules end



// Simple lexer (yylex): Reads input and returns tokens

int yylex(void) {

int c;

while ((c = getchar()) == ' ' || c == '\t') // Skip whitespace

;

if (isdigit(c)) { // Handle numbers

ungetc(c, stdin);

scanf("%d", &yylval);

return NUMBER;

}

if (c == '+' || c == '-' || c == '*' || c == '/' || c == '(' || c == ')') {

return c; // Return operator as token

}

if (c == '\n' || c == EOF) {

return 0; // End of input

}

return -1; // Invalid character

}



// Error handler

void yyerror(char *s) {

fprintf(stderr, "Error: %s\n", s);

}



int main(void) {

printf("Enter arithmetic expressions (e.g., 3 + 4 * 2), end with Ctrl+D:\n");

yyparse(); // Start parsing

return 0;

}