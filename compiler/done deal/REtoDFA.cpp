#include <iostream>
#include <vector>
#include <set>
#include <map>
#include <queue>
#include <string>
#include <iomanip>

using namespace std;

// Node types
enum NodeType
{
    LEAF,
    OR,
    CAT,
    STAR
};

// Node definition
struct Node
{
    NodeType type;
    char symbol;
    Node *left;
    Node *right;
    bool nullable;
    set<int> firstpos;
    set<int> lastpos;
    int position;
    int id;
};

int posCounter = 1;
int nodeCounter = 1;
map<int, set<int>> followposTable;
map<int, char> posToSymbol;

Node *makeLeaf(char symbol)
{
    Node *n = new Node{LEAF, symbol, nullptr, nullptr, false, {}, {}, posCounter, nodeCounter++};
    posToSymbol[posCounter] = symbol;
    posCounter++;
    return n;
}

Node *makeNode(NodeType type, Node *left, Node *right = nullptr)
{
    return new Node{type, '\0', left, right, false, {}, {}, 0, nodeCounter++};
}

bool computeNullable(Node *n)
{
    if (!n)
        return false;

    if (n->type == LEAF)
    {
        n->nullable = (n->symbol == 'e');
    }
    else if (n->type == OR)
    {
        n->nullable = computeNullable(n->left) || computeNullable(n->right);
    }
    else if (n->type == CAT)
    {
        n->nullable = computeNullable(n->left) && computeNullable(n->right);
    }
    else if (n->type == STAR)
    {
        n->nullable = true;
        computeNullable(n->left);
    }
    return n->nullable;
}

set<int> computeFirstpos(Node *n)
{
    if (!n)
        return {};

    if (n->type == LEAF)
    {
        if (n->symbol != 'e')
        {
            n->firstpos.insert(n->position);
        }
    }
    else if (n->type == OR)
    {
        auto l = computeFirstpos(n->left);
        auto r = computeFirstpos(n->right);
        n->firstpos.insert(l.begin(), l.end());
        n->firstpos.insert(r.begin(), r.end());
    }
    else if (n->type == CAT)
    {
        auto l = computeFirstpos(n->left);
        auto r = computeFirstpos(n->right);
        n->firstpos.insert(l.begin(), l.end());
        if (n->left->nullable)
        {
            n->firstpos.insert(r.begin(), r.end());
        }
    }
    else if (n->type == STAR)
    {
        auto l = computeFirstpos(n->left);
        n->firstpos.insert(l.begin(), l.end());
    }
    return n->firstpos;
}

set<int> computeLastpos(Node *n)
{
    if (!n)
        return {};

    if (n->type == LEAF)
    {
        if (n->symbol != 'e')
        {
            n->lastpos.insert(n->position);
        }
    }
    else if (n->type == OR)
    {
        auto l = computeLastpos(n->left);
        auto r = computeLastpos(n->right);
        n->lastpos.insert(l.begin(), l.end());
        n->lastpos.insert(r.begin(), r.end());
    }
    else if (n->type == CAT)
    {
        auto l = computeLastpos(n->left);
        auto r = computeLastpos(n->right);
        n->lastpos.insert(r.begin(), r.end()); // Always include right child's lastpos
        if (n->right->nullable)
        {
            n->lastpos.insert(l.begin(), l.end()); // Include left child's lastpos if right is nullable
        }
    }
    else if (n->type == STAR)
    {
        auto l = computeLastpos(n->left);
        n->lastpos.insert(l.begin(), l.end());
    }
    return n->lastpos;
}

void computeFollowpos(Node *n)
{
    if (!n)
        return;

    if (n->type == CAT)
    {
        for (int i : n->left->lastpos)
        {
            followposTable[i].insert(n->right->firstpos.begin(), n->right->firstpos.end());
        }
    }
    else if (n->type == STAR)
    {
        for (int i : n->lastpos)
        {
            followposTable[i].insert(n->firstpos.begin(), n->firstpos.end());
        }
    }

    computeFollowpos(n->left);
    computeFollowpos(n->right);
}

void printNode(Node *n, const string &comment = "")
{
    cout << "(" << (n->nullable ? "t" : "f") << ",         {";
    for (auto it = n->firstpos.begin(); it != n->firstpos.end(); ++it)
    {
        if (it != n->firstpos.begin())
            cout << ",";
        cout << *it;
    }
    cout << "},         {";
    for (auto it = n->lastpos.begin(); it != n->lastpos.end(); ++it)
    {
        if (it != n->lastpos.begin())
            cout << ",";
        cout << *it;
    }
    cout << "})";
    if (n->type == LEAF)
    {
        cout << "         [" << n->symbol << " Number:" << n->position << "]";
    }
    if (!comment.empty())
    {
        cout << "    <- " << comment;
    }
    cout << endl;
}

struct TreeNodes
{
    Node *a1, *a2, *b1, *orNode, *starNode, *cat1;
    Node *b2, *cat2, *b3, *cat3, *a3, *cat4, *hash, *final;
};

// Build tree for a(a+b)*bba#
TreeNodes buildTree()
{
    TreeNodes nodes;

    nodes.a1 = makeLeaf('a'); // 1
    nodes.a2 = makeLeaf('a'); // 2
    nodes.b1 = makeLeaf('b'); // 3
    nodes.orNode = makeNode(OR, nodes.a2, nodes.b1);
    nodes.starNode = makeNode(STAR, nodes.orNode);
    nodes.cat1 = makeNode(CAT, nodes.a1, nodes.starNode);

    nodes.b2 = makeLeaf('b'); // 4
    nodes.cat2 = makeNode(CAT, nodes.cat1, nodes.b2);

    nodes.b3 = makeLeaf('b'); // 5
    nodes.cat3 = makeNode(CAT, nodes.cat2, nodes.b3);

    nodes.a3 = makeLeaf('a'); // 6
    nodes.cat4 = makeNode(CAT, nodes.cat3, nodes.a3);

    nodes.hash = makeLeaf('#'); // 7
    nodes.final = makeNode(CAT, nodes.cat4, nodes.hash);

    return nodes;
}

// Convert to DFA and show table
void convertToDFA(TreeNodes &nodes)
{
    // Ensure nullable is computed first
    computeNullable(nodes.final);
    // Verify STAR node nullable property
    if (nodes.starNode->nullable != true)
    {
        nodes.starNode->nullable = true; // Force STAR to be nullable
    }
    computeFirstpos(nodes.final);
    computeLastpos(nodes.final);
    computeFollowpos(nodes.final);
    cout << "Converting a(a+b)*bba to DFA\n";
    cout << "\n=== Syntax Tree Node Details ===\n";
    cout << "(Nullable,    {FirstPos},      {LastPos})\n\n";
 
    printNode(nodes.a1);
    printNode(nodes.a2);
    printNode(nodes.b1);
    printNode(nodes.b2);
    printNode(nodes.b3);
    printNode(nodes.a3);
    printNode(nodes.hash);

    printNode(nodes.orNode, "OR node");
    printNode(nodes.starNode, "STAR node");
    printNode(nodes.cat1, "a + STAR");
    printNode(nodes.cat2, "+b4");
    printNode(nodes.cat3, "+b5");
    printNode(nodes.cat4, "+a6");
    printNode(nodes.final, "+#");

    cout << "\n=== Followpos Table ===\n";
    for (auto &[pos, follow] : followposTable)
    {
        cout << pos << " -> { ";
        for (int f : follow)
            cout << f << " ";
        cout << "}\n";
    }

    vector<set<int>> DStates;
    map<set<int>, int> stateIDs;
    queue<set<int>> q;

    vector<map<char, int>> Dtran;
    vector<bool> isAccepting;

    q.push(nodes.final->firstpos);
    stateIDs[nodes.final->firstpos] = 0;
    DStates.push_back(nodes.final->firstpos);
    Dtran.emplace_back();
    isAccepting.push_back(nodes.final->firstpos.count(posCounter - 1));

    while (!q.empty())
    {
        auto S = q.front();
        q.pop();
        int fromID = stateIDs[S];

        set<char> symbols;
        for (int p : S)
        {
            if (posToSymbol[p] != '#')
            {
                symbols.insert(posToSymbol[p]);
            }
        }

        for (char a : symbols)
        {
            set<int> U;
            for (int p : S)
            {
                if (posToSymbol[p] == a)
                {
                    U.insert(followposTable[p].begin(), followposTable[p].end());
                }
            }

            if (U.empty())
                continue;

            if (!stateIDs.count(U))
            {
                int newID = DStates.size();
                DStates.push_back(U);
                stateIDs[U] = newID;
                q.push(U);
                Dtran.emplace_back();
                isAccepting.push_back(U.count(posCounter - 1));
            }
            Dtran[fromID][a] = stateIDs[U];
        }
    }

    cout << "\n=== DFA TRANSITION TABLE ===\n";
    cout << setw(8) << "State" << setw(8) << "a" << setw(8) << "b" << setw(12) << "Accepting\n";
    for (size_t i = 0; i < DStates.size(); ++i)
    {
        cout << "S" << i + 1 << setw(7);
        if (Dtran[i].count('a'))
            cout << "S" << Dtran[i]['a'] + 1;
        else
            cout << "-";
        cout << setw(8);
        if (Dtran[i].count('b'))
            cout << "S" << Dtran[i]['b'] + 1;
        else
            cout << "-";
        cout << setw(12) << (isAccepting[i] ? "Yes" : "No") << endl;
    }
}

// Main
int main()
{
    TreeNodes nodes = buildTree();
    convertToDFA(nodes);
    return 0;
}