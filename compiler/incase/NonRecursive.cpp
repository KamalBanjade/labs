#include <iostream>
#include <vector>
#include <string>
#include <map>
#include <set>
#include <stack>
#include <algorithm>
#include <iomanip>

using namespace std;

class PredictiveParser {
    vector<string> terminals = {"i", "+", "*", "(", ")"};
    vector<string> nonTerminals = {"E", "E'", "T", "T'", "F"};
    string startSymbol = "E";
    map<string, vector<vector<string>>> productions = {
        {"E", {{"T", "E'"}}},
        {"E'", {{"+", "T", "E'"}, {"eps"}}},
        {"T", {{"F", "T'"}}},
        {"T'", {{"*", "F", "T'"}, {"eps"}}},
        {"F", {{"(", "E", ")"}, {"i"}}}
    };
    
    map<string, set<string>> first, follow;
    map<pair<string, string>, vector<string>> table;

public:
    bool isTerm(const string& s) { return find(terminals.begin(), terminals.end(), s) != terminals.end(); }
    
    set<string> getFirst(const string& sym) {
        set<string> res;
        if (isTerm(sym)) { res.insert(sym); return res; }
        
        for (auto& prod : productions[sym]) {
            if (prod[0] == "eps") res.insert("eps");
            else {
                for (auto& s : prod) {
                    auto f = getFirst(s);
                    for (auto& x : f) if (x != "eps") res.insert(x);
                    if (f.find("eps") == f.end()) break;
                }
            }
        }
        return res;
    }
    
    void build() {
        // FIRST sets
        for (auto& nt : nonTerminals) first[nt] = getFirst(nt);
        
        // FOLLOW sets initialization
        for (auto& nt : nonTerminals) follow[nt] = set<string>();
        follow[startSymbol].insert("$");
        
        // FOLLOW sets - run until no changes
        bool changed = true;
        while (changed) {
            changed = false;
            for (auto& nt : nonTerminals) {
                for (auto& prod : productions[nt]) {
                    for (size_t i = 0; i < prod.size(); i++) {
                        if (find(nonTerminals.begin(), nonTerminals.end(), prod[i]) != nonTerminals.end()) {
                            bool epsilonAll = true;
                            for (size_t j = i + 1; j < prod.size(); j++) {
                                
                                // Direct terminal after non-terminal
                                if (isTerm(prod[j])) {
                                    if (follow[prod[i]].insert(prod[j]).second) changed = true;
                                    epsilonAll = false;
                                    break;
                                }
                                
                                // Non-terminal: add FIRST without eps
                                for (auto& f : first[prod[j]]) {
                                    if (f != "eps")
                                        if (follow[prod[i]].insert(f).second) changed = true;
                                }
                                
                                // If no epsilon, stop
                                if (first[prod[j]].count("eps") == 0) {
                                    epsilonAll = false;
                                    break;
                                }
                            }
                            // End-of-production or all epsilon → add FOLLOW of LHS
                            if (epsilonAll) {
                                for (auto& f : follow[nt])
                                    if (follow[prod[i]].insert(f).second) changed = true;
                            }
                        }
                    }
                }
            }
        }
        
        // Parsing table
        for (auto& nt : nonTerminals) {
            for (auto& prod : productions[nt]) {
                set<string> fp;
                for (auto& sym : prod) {
                    if (sym == "eps") { fp.insert("eps"); break; }
                    auto f = isTerm(sym) ? set<string>{sym} : first[sym];
                    for (auto& x : f) if (x != "eps") fp.insert(x);
                    if (f.find("eps") == f.end()) break;
                }
                for (auto& f : fp) if (f != "eps") table[{nt, f}] = prod;
                if (fp.count("eps")) {
                    for (auto& f : follow[nt]) table[{nt, f}] = prod;
                }
            }
        }
    }
    
    void show() {
        cout << "=== GRAMMAR ===\n";
        for (auto& p : productions) {
            cout << p.first << " -> ";
            for (size_t i = 0; i < p.second.size(); i++) {
                if (i) cout << " | ";
                for (auto& s : p.second[i]) cout << s;
            }
            cout << "\n";
        }
        
        // FIRST sets
        cout << "\n=== FIRST SETS ===\n";
        cout << left << setw(8) << "NT" << "FIRST\n";
        cout << string(20, '-') << "\n";
        for (auto& nt : nonTerminals) {
            cout << left << setw(8) << nt << "{";
            for (auto& s : first[nt]) cout << s << " ";
            cout << "}\n";
        }
        
        // FOLLOW sets
        cout << "\n=== FOLLOW SETS ===\n";
        cout << left << setw(8) << "NT" << "FOLLOW\n";
        cout << string(20, '-') << "\n";
        for (auto& nt : nonTerminals) {
            cout << left << setw(8) << nt << "{";
            for (auto& s : follow[nt]) cout << s << " ";
            cout << "}\n";
        }
        
        // Parsing table
        cout << "\n=== PARSING TABLE ===\n";
        cout << left << setw(6) << "NT";
        for (auto& t : terminals) cout << setw(12) << t;
        cout << setw(12) << "$\n";
        cout << string(6 + (terminals.size() + 1) * 12, '-') << "\n";
        
        for (auto& nt : nonTerminals) {
            cout << left << setw(6) << nt;
            for (auto& t : terminals) {
                auto entry = table[{nt, t}];
                string cell = "";
                if (!entry.empty()) {
                    cell = nt + "->";
                    for (auto& s : entry) cell += s;
                }
                cout << setw(12) << cell;
            }
            auto dollarEntry = table[{nt, "$"}];
            string dollarCell = "";
            if (!dollarEntry.empty()) {
                dollarCell = nt + "->";
                for (auto& s : dollarEntry) dollarCell += s;
            }
            cout << setw(12) << dollarCell << "\n";
        }
    }
    
    void parse(string input) {
        stack<string> stk;
        cout << "\n=== PARSING: " << input << " ===\n";
        input += "$";
        int pos = 0;
        
        stk.push("$");
        stk.push(startSymbol);
        
        cout << left << setw(15) << "Stack" << setw(15) << "Input" << "Action\n";
        cout << string(35, '-') << "\n";
        
        while (stk.top() != "$" && pos < int(input.length())) {
            string top = stk.top(), curr = string(1, input[pos]);
            
            // Display stack
            stack<string> temp = stk;
            vector<string> stackVec;
            while (!temp.empty()) {
                stackVec.push_back(temp.top());
                temp.pop();
            }
            reverse(stackVec.begin(), stackVec.end());
            string stackStr;
            for (auto& s : stackVec) stackStr += s;
            
            if (isTerm(top)) {
                if (top == curr) { 
                    cout << left << setw(15) << stackStr << setw(15) << input.substr(pos) 
                         << "Match " << top << "\n";
                    stk.pop(); pos++; 
                }
                else { cout << "ERROR\n"; return; }
            } else {
                auto entry = table[{top, curr}];
                if (!entry.empty()) {
                    string action = top + " -> ";
                    for (auto& s : entry) action += s + " ";
                    cout << left << setw(15) << stackStr << setw(15) << input.substr(pos) 
                         << action << "\n";
                    stk.pop();
                    if (entry[0] != "eps") 
                        for (int i = entry.size()-1; i >= 0; i--) stk.push(entry[i]);
                } else { cout << "ERROR\n"; return; }
            }
        }
        cout << (stk.top() == "$" && pos == int(input.length()) - 1 ? "SUCCESS\n" : "FAILED\n");
    }
};

int main() {
    PredictiveParser p;
    p.build();
    p.show();
    
    string input = "i+i*i";
    p.parse(input);
    return 0;
}
