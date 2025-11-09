#include <iostream>
#include <string>
#include <cstring>
using namespace std;

void trimLeading(string& str) {
    size_t index = str.find_first_not_of(" \t");
    if (index != string::npos)
        str = str.substr(index);
    else
        str.clear();
}

bool isNonToken(string line) {
    trimLeading(line);

    if (line.rfind("#", 0) == 0) return true;                             // preprocessor
    if (line.rfind("//", 0) == 0) return true;                            // single-line comment
    if (line.rfind("/*", 0) == 0 && line.find("*/") != string::npos) return true; // block comment
    return false;
}

int main() {
    string code[] = {
        "#include <iostream>",
        "int main() {",
        "    // Print Hello World",
        "    cout << \"Hello World\";",
        "    return 0;",
        "}",
        "/* End of program */"
    };

    int lineCount = sizeof(code) / sizeof(code[0]);

    cout << "Token Classification:\n\n";

    for (int i = 0; i < lineCount; i++) {
        string line = code[i];
        cout << "Line " << i + 1 << ": " << line
             << " -> " << (isNonToken(line) ? "NON-TOKEN" : "TOKEN") << "\n";
    }

    return 0;
}
