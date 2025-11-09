#include <iostream>
#include <vector>
#include <string>
#include <set>
#include <map>
#include <stack>
#include <algorithm>
#include <iomanip>
#include <cctype>

using namespace std;

struct Production {
    string left;
    string right;
    
    Production(string l, string r) : left(l), right(r) {}
    
    bool operator<(const Production& other) const {
        if (left != other.left) return left < other.left;
        return right < other.right;
    }
    
    string toString() const {
        return left + " -> " + right;
    }
};

struct Item {
    Production prod;
    int dot_pos;
    
    Item(Production p, int pos) : prod(p), dot_pos(pos) {}
    
    bool operator<(const Item& other) const {
        if (prod.left != other.prod.left) return prod.left < other.prod.left;
        if (prod.right != other.prod.right) return prod.right < other.prod.right;
        return dot_pos < other.dot_pos;
    }
    
    bool operator==(const Item& other) const {
        return prod.left == other.prod.left && 
               prod.right == other.prod.right && 
               dot_pos == other.dot_pos;
    }
    
    string toString() const {
        string result = prod.left + " -> ";
        for (int i = 0; i < prod.right.length(); i++) {
            if (i == dot_pos) result += ".";
            result += prod.right[i];
        }
        if (dot_pos == prod.right.length()) result += ".";
        return result;
    }
    
    char getNextSymbol() const {
        if (dot_pos < prod.right.length()) {
            return prod.right[dot_pos];
        }
        return '\0';
    }
    
    bool isComplete() const {
        return dot_pos == prod.right.length();
    }
};

class SLRParser {
private:
    vector<Production> productions;
    set<char> terminals;
    set<char> nonTerminals;
    char startSymbol;
    vector<set<Item>> states;
    map<pair<int, char>, int> gotoTable;
    map<pair<int, char>, string> actionTable;
    map<char, set<char>> firstSets;
    map<char, set<char>> followSets;

public:
    SLRParser() {
        // Grammar: S' -> S, S -> AA, A -> aA, A -> b
        productions.push_back(Production("E'", "E"));
        productions.push_back(Production("E", "E+T"));
        productions.push_back(Production("E", "T"));
        productions.push_back(Production("T", "T*F"));
        productions.push_back(Production("T", "F"));
        productions.push_back(Production("F", "(E)"));
        productions.push_back(Production("F", "i"));
        
        startSymbol = 'E';
        terminals = {'+', '*','(',')','i','$'};
        nonTerminals = {'E', 'T', 'F'};
    }
    
    set<Item> closure(set<Item> items) {
        set<Item> result = items;
        bool changed = true;
        
        while (changed) {
            changed = false;
            set<Item> newItems = result;
            
            for (const Item& item : result) {
                char nextSym = item.getNextSymbol();
                if (nextSym != '\0' && nonTerminals.count(nextSym)) {
                    for (const Production& prod : productions) {
                        if (prod.left.length() == 1 && prod.left[0] == nextSym) {
                            Item newItem(prod, 0);
                            if (newItems.find(newItem) == newItems.end()) {
                                newItems.insert(newItem);
                                changed = true;
                            }
                        }
                    }
                }
            }
            result = newItems;
        }
        return result;
    }
    
    set<Item> gotoSet(const set<Item>& items, char symbol) {
        set<Item> result;
        
        for (const Item& item : items) {
            if (item.getNextSymbol() == symbol) {
                Item newItem(item.prod, item.dot_pos + 1);
                result.insert(newItem);
            }
        }
        
        return closure(result);
    }
    
    void computeFirstSets() {
        bool changed = true;
        
        while (changed) {
            changed = false;
            
            for (const Production& prod : productions) {
                if (prod.left.length() != 1) continue;
                char A = prod.left[0];
                
                if (prod.right.empty()) {
                    // epsilon, but none
                } else {
                    char firstSym = prod.right[0];
                    if (terminals.count(firstSym)) {
                        if (firstSets[A].insert(firstSym).second) {
                            changed = true;
                        }
                    } else if (nonTerminals.count(firstSym)) {
                        for (char sym : firstSets[firstSym]) {
                            if (firstSets[A].insert(sym).second) {
                                changed = true;
                            }
                        }
                    }
                }
            }
        }
    }
    
    void computeFollowSets() {
        followSets['S'].insert('$');
        
        bool changed = true;
        while (changed) {
            changed = false;
            
            for (const Production& prod : productions) {
                for (int i = 0; i < prod.right.length(); i++) {
                    char A = prod.right[i];
                    if (nonTerminals.count(A)) {
                        if (i + 1 < prod.right.length()) {
                            char next = prod.right[i + 1];
                            bool added = false;
                            if (terminals.count(next)) {
                                if (followSets[A].insert(next).second) {
                                    added = true;
                                }
                            } else if (nonTerminals.count(next)) {
                                for (char sym : firstSets[next]) {
                                    if (followSets[A].insert(sym).second) {
                                        added = true;
                                    }
                                }
                                // Assuming no nullables
                            }
                            if (added) {
                                changed = true;
                            }
                        } else {
                            char leftSym = prod.left[0];
                            for (char sym : followSets[leftSym]) {
                                if (followSets[A].insert(sym).second) {
                                    changed = true;
                                }
                            }
                        }
                    }
                }
            }
        }
    }
    
    void buildCanonicalCollection() {
        // Start with I0 = closure({S' -> .S})
        set<Item> initial;
        initial.insert(Item(productions[0], 0));
        states.push_back(closure(initial));
        
        bool changed = true;
        while (changed) {
            changed = false;
            int currentSize = states.size();
            
            for (int i = 0; i < currentSize; i++) {
                set<char> symbols;
                
                // Collect all symbols after dots
                for (const Item& item : states[i]) {
                    char sym = item.getNextSymbol();
                    if (sym != '\0') {
                        symbols.insert(sym);
                    }
                }
                
                // Sort symbols with custom order
                vector<char> symbols_vec(symbols.begin(), symbols.end());
                sort(symbols_vec.begin(), symbols_vec.end(), [](char a, char b) -> bool {
                    bool ua = isupper(a), ub = isupper(b);
                    if (ua && ub) {
                        return a > b;  // 'S' before 'A'
                    } else if (ua != ub) {
                        return ua;  // upper before lower
                    } else {
                        return a < b;
                    }
                });
                
                // Compute goto for each symbol
                for (char sym : symbols_vec) {
                    set<Item> gotoResult = gotoSet(states[i], sym);
                    if (!gotoResult.empty()) {
                        // Check if this state already exists
                        int stateIndex = -1;
                        for (int j = 0; j < states.size(); j++) {
                            if (states[j] == gotoResult) {
                                stateIndex = j;
                                break;
                            }
                        }
                        
                        if (stateIndex == -1) {
                            // New state
                            states.push_back(gotoResult);
                            stateIndex = states.size() - 1;
                            changed = true;
                        }
                        
                        gotoTable[{i, sym}] = stateIndex;
                    }
                }
            }
        }
    }
    
    // void buildParsingTable() {
    //     computeFirstSets();
    //     computeFollowSets();
        
    //     for (int i = 0; i < states.size(); i++) {
    //         for (const Item& item : states[i]) {
    //             if (item.isComplete()) {
    //                 if (item.prod.left == "S'" && item.prod.right == "S") {
    //                     // Accept action
    //                     actionTable[{i, '$'}] = "acc";
    //                 } else {
    //                     // Reduce action
    //                     char leftSym = item.prod.left[0];
    //                     string reduceAction = "r";
    //                     for (int j = 0; j < productions.size(); j++) {
    //                         if (productions[j].left == item.prod.left && 
    //                             productions[j].right == item.prod.right) {
    //                             reduceAction += to_string(j);
    //                             break;
    //                         }
    //                     }
    //                     for (char sym : followSets[leftSym]) {
    //                         actionTable[{i, sym}] = reduceAction;
    //                     }
    //                 }
    //             } else {
    //                 char nextSym = item.getNextSymbol();
    //                 if (terminals.count(nextSym) && nextSym != '$') {
    //                     // Shift action
    //                     if (gotoTable.count({i, nextSym})) {
    //                         actionTable[{i, nextSym}] = "s" + to_string(gotoTable[{i, nextSym}]);
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // }
    
    void displayCanonicalCollection() {
        cout << "\n=== CANONICAL COLLECTION ===" << endl;
        for (int i = 0; i < states.size(); i++) {
            cout << "I" << i << ":" << endl;
            for (const Item& item : states[i]) {
                cout << "  " << item.toString() << endl;
            }
            cout << endl;
        }
    }
    
    // void displayActionTable() {
    //     cout << "\n=== ACTION TABLE ===" << endl;
    //     cout << setw(8) << "State";
    //     for (char term : {'a', 'b', '$'}) {
    //         cout << setw(8) << term;
    //     }
    //     cout << endl;
        
    //     for (int i = 0; i < states.size(); i++) {
    //         cout << setw(8) << i;
    //         for (char term : {'a', 'b', '$'}) {
    //             if (actionTable.count({i, term})) {
    //                 cout << setw(8) << actionTable[{i, term}];
    //             } else {
    //                 cout << setw(8) << "-";
    //             }
    //         }
    //         cout << endl;
    //     }
    // }
    
    // void displayGotoTable() {
    //     cout << "\n=== GOTO TABLE ===" << endl;
    //     cout << setw(8) << "State";
    //     for (char nonTerm : {'A', 'S'}) {
    //         cout << setw(8) << nonTerm;
    //     }
    //     cout << endl;
        
    //     for (int i = 0; i < states.size(); i++) {
    //         cout << setw(8) << i;
    //         for (char nonTerm : {'A', 'S'}) {
    //             if (gotoTable.count({i, nonTerm})) {
    //                 cout << setw(8) << gotoTable[{i, nonTerm}];
    //             } else {
    //                 cout << setw(8) << "-";
    //             }
    //         }
    //         cout << endl;
    //     }
    // }
    
    // bool parse(string input) {
    //     cout << "\n=== PARSING STEPS FOR INPUT: " << input << " ===" << endl;
        
    //     stack<int> stateStack;
    //     stack<char> symbolStack;
        
    //     stateStack.push(0);
    //     input += "$";
        
    //     int step = 1;
    //     int pos = 0;
        
    //     cout << setw(5) << "Step" << setw(15) << "Stack" << setw(15) << "Input" 
    //          << setw(15) << "Action" << endl;
    //     cout << string(50, '-') << endl;
        
    //     while (true) {
    //         int currentState = stateStack.top();
    //         char currentSymbol = input[pos];
            
    //         // Display current configuration
    //         cout << setw(5) << step++;
            
    //         // Display stack
    //         stack<int> tempStateStack = stateStack;
    //         stack<char> tempSymbolStack = symbolStack;
    //         vector<int> states_vec;
    //         vector<char> symbols_vec;
            
    //         while (!tempStateStack.empty()) {
    //             states_vec.push_back(tempStateStack.top());
    //             tempStateStack.pop();
    //         }
    //         while (!tempSymbolStack.empty()) {
    //             symbols_vec.push_back(tempSymbolStack.top());
    //             tempSymbolStack.pop();
    //         }
            
    //         string stackStr = "0";
    //         for (int i = symbols_vec.size() - 1; i >= 0; i--) {
    //             stackStr += symbols_vec[i];
    //             stackStr += to_string(states_vec[i]);
    //         }
    //         cout << setw(15) << stackStr;
            
    //         // Display remaining input
    //         cout << setw(15) << input.substr(pos);
            
    //         // Check action
    //         if (!actionTable.count({currentState, currentSymbol})) {
    //             cout << setw(15) << "ERROR" << endl;
    //             return false;
    //         }
            
    //         string action = actionTable[{currentState, currentSymbol}];
    //         cout << setw(15) << action << endl;
            
    //         if (action == "acc") {
    //             cout << "\nParsing completed successfully!" << endl;
    //             return true;
    //         } else if (action[0] == 's') {
    //             // Shift
    //             int nextState = stoi(action.substr(1));
    //             symbolStack.push(currentSymbol);
    //             stateStack.push(nextState);
    //             pos++;
    //         } else if (action[0] == 'r') {
    //             // Reduce
    //             int prodNum = stoi(action.substr(1));
    //             Production& prod = productions[prodNum];
                
    //             cout << "      Reduce by: " << prod.toString() << endl;
                
    //             // Pop symbols and states
    //             for (int i = 0; i < prod.right.length(); i++) {
    //                 symbolStack.pop();
    //                 stateStack.pop();
    //             }
                
    //             // Push non-terminal
    //             char leftSym = prod.left[0];
    //             symbolStack.push(leftSym);
                
    //             // Get goto state
    //             int gotoState = gotoTable[{stateStack.top(), leftSym}];
    //             stateStack.push(gotoState);
    //         } else {
    //             cout << setw(15) << "ERROR" << endl;
    //             return false;
    //         }
    //     }
    // }
    
    void run() {
        cout << "SLR Parser for Grammar:" << endl;
        cout << "E' -> E" << endl;
        cout << "E -> E+T" << endl;
        cout << "E ->T" << endl;
        cout << "T -> T*F" << endl;
        cout << "T -> F" << endl;
        cout << "F -> (E)" << endl;
        cout << "F ->i" << endl;
        
        buildCanonicalCollection();
        // buildParsingTable();
        
        displayCanonicalCollection();
        // displayActionTable();
        // displayGotoTable();
        
        // Test with input "ab" (should parse in 4-5 steps)
        // parse("bb");
    }
};

int main() {
    SLRParser parser;
    parser.run();
    return 0;
}