#include <stdio.h>
#include <string.h>

#define MAX_SYMBOLS 100


typedef struct {
    char name[50];
    char type[20];
    int location;
    char scope[20];
} SymbolInfo;


SymbolInfo table[MAX_SYMBOLS];
int symbolCount = 0;


void insertSymbol(const char* name, const char* type, int location, const char* scope);
int lookupSymbol(const char* name);
void modifySymbol(const char* name, const char* newType, int newLocation, const char* newScope);
void deleteSymbol(const char* name);
void displayTable();

// Insert a symbol into the table
void insertSymbol(const char* name, const char* type, int location, const char* scope) {
    if (lookupSymbol(name) != -1) {
        printf("Warning: Symbol '%s' already exists!\n", name);
        return;
    }

    if (symbolCount >= MAX_SYMBOLS) {
        printf("Error: Symbol table full!\n");
        return;
    }

    strcpy(table[symbolCount].name, name);
    strcpy(table[symbolCount].type, type);
    table[symbolCount].location = location;
    strcpy(table[symbolCount].scope, scope);
    symbolCount++;

    printf("Inserted: %s (%s)\n", name, type);
}

// Lookup a symbol and return its index
int lookupSymbol(const char* name) {
    for (int i = 0; i < symbolCount; i++) {
        if (strcmp(table[i].name, name) == 0) {
            printf("Found '%s': %s at location %d in scope %s\n",
                   name, table[i].type, table[i].location, table[i].scope);
            return i;
        }
    }
    printf("Symbol '%s' not found (returned -1)\n", name);
    return -1;
}

// Modify existing symbol
void modifySymbol(const char* name, const char* newType, int newLocation, const char* newScope) {
    int index = lookupSymbol(name);
    if (index == -1) {
        printf("Cannot modify '%s' - not found!\n", name);
        return;
    }

    printf("Modified '%s': ", name);
    if (strlen(newType) > 0) {
        printf("type: %s -> %s ", table[index].type, newType);
        strcpy(table[index].type, newType);
    }
    if (newLocation != -1) {
        printf("location: %d -> %d ", table[index].location, newLocation);
        table[index].location = newLocation;
    }
    if (strlen(newScope) > 0) {
        printf("scope: %s -> %s ", table[index].scope, newScope);
        strcpy(table[index].scope, newScope);
    }
    printf("\n");
}

// Delete a symbol
void deleteSymbol(const char* name) {
    int index = lookupSymbol(name);
    if (index == -1) {
        printf("Cannot delete '%s' - not found!\n", name);
        return;
    }

    for (int i = index; i < symbolCount - 1; i++) {
        table[i] = table[i + 1];
    }
    symbolCount--;
    printf("Deleted: %s\n", name);
}

// Display the symbol table
void displayTable() {
   
    printf("SYMBOL TABLE\n");
    printf("============\n");

    if (symbolCount == 0) {
        printf(" [TABLE IS EMPTY]\n");
        printf("=================\n");
        return;
    }

    printf("| %-15s | %-10s | %-10s | %-10s |\n", "Name", "Type", "Location", "Scope");
    printf("----------------------------------------------------------------------\n");

    for (int i = 0; i < symbolCount; i++) {
        printf("| %-15s | %-10s | %-10d | %-10s |\n",
               table[i].name, table[i].type, table[i].location, table[i].scope);
    }
    printf("======================================================================\n\n");
}

//-----------------------------------------
// Main Function
//-----------------------------------------
int main() {
    printf("SYMBOL TABLE IMPLEMENTATION IN C\n");

    printf("\n0. Initial Empty Table:\n");
    displayTable();

    printf("PERFORMING OPERATIONS ON SYMBOL TABLE:\n");
    printf("--------------------------------------\n");

    printf("\n1. INSERT Operations:\n");
    insertSymbol("x", "int", 10, "local");
    insertSymbol("y", "float", 11, "local");
    insertSymbol("sum", "function", 5, "global");
    insertSymbol("arr", "int[]", 12, "local");
    insertSymbol("temp", "char", 15, "local");
    displayTable();

    printf("\n2. LOOKUP Operations:\n");
    lookupSymbol("x");
    lookupSymbol("sum");
    lookupSymbol("nonexistent");

    printf("\n3. DELETE Operations:\n");
    deleteSymbol("temp");
    deleteSymbol("y");
    deleteSymbol("notfound");
    displayTable();

    printf("\n4. MODIFY Operations:\n");
    modifySymbol("x", "float", 20, "global");
    modifySymbol("sum", "", 10, "");
    modifySymbol("nonexistent", "", -1, "");
    displayTable();

    return 0;
}
