#include <iostream>
#include <vector>
#include <string>
#include <map>
#include <set>
#include <algorithm>
#include <iomanip>

using namespace std;

class AmbiguityChecker {
    // vector<string> terminals = {"i", "+", "*", "(", ")"};
    // vector<string> nonTerminals = {"E", "E'", "T", "T'", "F"};
    // string startSymbol = "E";
    // map<string, vector<vector<string>>> productions = {
    //     {"E", {{"T", "E'"}}},
    //     {"E'", {{"+", "T", "E'"}, {"eps"}}},
    //     {"T", {{"F", "T'"}}},
    //     {"T'", {{"*", "F", "T'"}, {"eps"}}},
    //     {"F", {{"(", "E", ")"}, {"i"}}}
    // };
    
    // Ambiguous grammar - uncomment to test:
    
    vector<string> terminals = {"i", "+", "*", "a", "b"};
    vector<string> nonTerminals = {"S", "A"};
    string startSymbol = "S";
    map<string, vector<vector<string>>> productions = {
        {"S", {{"i", "A", "a"}, {"i", "A", "b"}}},
        {"A", {{"+"}, {"*"}}}
    };
    
    
    map<string, set<string>> first, follow;
    map<pair<string, string>, vector<vector<string>>> table;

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
    
    bool check() {
        // FIRST sets
        for (auto& nt : nonTerminals) first[nt] = getFirst(nt);
        
        // FOLLOW sets  
        for (auto& nt : nonTerminals) follow[nt] = set<string>();
        follow[startSymbol].insert("$");
        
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
        
        
        // Build table and check conflicts
        bool ambiguous = false;
        for (auto& nt : nonTerminals) {
            for (auto& prod : productions[nt]) {
                set<string> fp;
                
                for (auto& sym : prod) {
                    if (sym == "eps") { fp.insert("eps"); break; }
                    auto f = isTerm(sym) ? set<string>{sym} : first[sym];
                    for (auto& x : f) if (x != "eps") fp.insert(x);
                    if (f.find("eps") == f.end()) break;
                }
                
                for (auto& f : fp) {
                    if (f != "eps") {
                        table[{nt, f}].push_back(prod);
                        if (table[{nt, f}].size() > 1) ambiguous = true;
                    }
                }
                
                if (fp.count("eps")) {
                    for (auto& f : follow[nt]) {
                        table[{nt, f}].push_back(prod);
                        if (table[{nt, f}].size() > 1) ambiguous = true;
                    }
                }
            }
        }
        
        // Display results
        cout << "=== GRAMMAR ===\n";
        for (auto& p : productions) {
            cout << p.first << " -> ";
            for (size_t i = 0; i < p.second.size(); i++) {
                if (i) cout << " | ";
                for (auto& s : p.second[i]) cout << s << " ";
            }
            cout << "\n";
        }
        
        cout << "\n=== PARSING TABLE ===\n";
        cout << left << setw(8) << "NT";
        for (auto& t : terminals) cout << setw(15) << t;
        cout << setw(15) << "$\n" << string(8 + (terminals.size() + 1) * 15, '-') << "\n";
        
        for (auto& nt : nonTerminals) {
            cout << left << setw(8) << nt;
            for (auto& t : terminals) {
                auto entries = table[{nt, t}];
                string cell = "";
                if (entries.size() == 0) cell = "-";
                else {
                    for (size_t i = 0; i < entries.size(); i++) {
                        if (i > 0) cell += "/";
                        cell += nt + "->";
                        for (auto& s : entries[i]) cell += s;
                    }
                }
                cout << setw(15) << cell;
            }
            
            auto dollarEntries = table[{nt, "$"}];
            string dollarCell = "";
            if (dollarEntries.size() == 0) dollarCell = "-";
            else {
                for (size_t i = 0; i < dollarEntries.size(); i++) {
                    if (i > 0) dollarCell += "/";
                    dollarCell += nt + "->";
                    for (auto& s : dollarEntries[i]) dollarCell += s;
                }
            }
            cout << setw(15) << dollarCell << "\n";
        }
        
        cout << "\n=== RESULT ===\n";
        cout << "Grammar is " << (ambiguous ? "AMBIGUOUS" : "UNAMBIGUOUS") << "\n";
        cout << "LL(1): " << (ambiguous ? "NO" : "YES") << "\n";
        
        return ambiguous;
    }
};

int main() {
    AmbiguityChecker checker;
    checker.check();
    return 0;
}
