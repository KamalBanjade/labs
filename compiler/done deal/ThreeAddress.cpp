#include <iostream>
#include <stack>
#include <string>
#include <cctype>
using namespace std;

// Function to check operator precedence
int precedence(char op) {
    if (op == '+' || op == '-') return 1;
    if (op == '*' || op == '/') return 2;
    return 0;
}

// Function to perform operation (generate TAC)
void generateTAC(string postfix) {
    stack<string> s;
    int tempCount = 1;
    
    cout << "\n--- THREE ADDRESS CODE ---\n";
    
    for (char ch : postfix) {
        if (isalnum(ch)) {  // Operand (a, b, c, etc.)
            string op(1, ch);
            s.push(op);
        } else {            // Operator (+, -, *, /)
            string op2 = s.top(); s.pop();
            string op1 = s.top(); s.pop();
            
            string temp = "t" + to_string(tempCount++);
            cout << temp << " = " << op1 << " " << ch << " " << op2 << endl;
            
            s.push(temp);  // Push temporary result
        }
    }
}

// Function to convert infix to postfix
string infixToPostfix(string infix) {
    stack<char> st;
    string postfix = "";
    
    for (char ch : infix) {
        if (isalnum(ch)) {
            postfix += ch;
        } 
        else if (ch == '(') {
            st.push(ch);
        } 
        else if (ch == ')') {
            while (!st.empty() && st.top() != '(') {
                postfix += st.top();
                st.pop();
            }
            st.pop(); // remove '('
        } 
        else { // Operator
            while (!st.empty() && precedence(st.top()) >= precedence(ch)) {
                postfix += st.top();
                st.pop();
            }
            st.push(ch);
        }
    }
    
    while (!st.empty()) {
        postfix += st.top();
        st.pop();
    }
    
    return postfix;
}

int main() {
    string expr;
    cout << "Enter arithmetic expression: ";
    cin >> expr;

    string postfix = infixToPostfix(expr);
    
    cout << "\nPostfix Expression: " << postfix << endl;
    generateTAC(postfix);
    
    return 0;
}
