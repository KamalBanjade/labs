#include <iostream>
#include <string>
using namespace std;

bool isAcceptedByDFA(const string& str) {
    int state = 0;

    for (char ch : str) {
        switch (state) {
            case 0:
                if (ch == 'a')
                    state = 1;
                else if (ch == 'b')
                    return false;
                break;

            case 1:
                if (ch == 'a')
                    state = 1;
                else if (ch == 'b')
                    state = 2;
                else
                    return false;
                break;

            case 2:
                if (ch == 'b')
                    state = 3;
                else
                    return false;
                break;

            case 3:
                if (ch == 'b')
                    state = 3;
                else
                    return false;
                break;
        }
    }

    return state == 0 || state == 1 || state == 2 || state == 3;
}

int main() {
    string input;
    cout << "Enter a string of a's and b's: ";
    cin >> input;

    if (isAcceptedByDFA(input))
        cout << "Accepted by DFA.\n";
    else
        cout << "Rejected by DFA.\n";

    return 0;
}
