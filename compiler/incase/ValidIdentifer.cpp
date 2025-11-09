#include <iostream>
#include <cctype>
#include <string>
using namespace std;

bool isValidIdentifier(const string& str) {
    if (str.empty())
        return false;

    if (!isalpha(str[0]) && str[0] != '_')
        return false;

    for (size_t i = 1; i < str.length(); i++) {
        if (!isalnum(str[i]) && str[i] != '_')
            return false;
    }

    return true;
}

int main() {
    string identifiers[] = {
        "_value",
        "2cool",
        "myVar123",
        "user-name",
        "",
        "Total_sum"
    };

    int count = sizeof(identifiers) / sizeof(identifiers[0]);

    cout << "Identifier Validation (No Keyword Check):\n\n";

    for (int i = 0; i < count; i++) {
        cout << "Identifier: " << identifiers[i]
             << " -> " << (isValidIdentifier(identifiers[i]) ? "Valid" : "Invalid") << "\n";
    }

    return 0;
}
