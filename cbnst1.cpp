#include <bits/stdc++.h>
using namespace std;
int main()
{

    cout << "Name: Diya Bisht" << endl<< "SID: 2261201" << endl;
    double number;
    cout << "Enter a decimal number: ";
    cin >> number;
    double roundedNumber = round(number);
    cout << "Rounded Off: " << roundedNumber << endl;
    int truncatedNumber = static_cast<int>(number); 
    cout << "Truncated: " << truncatedNumber << endl; 
    
    return 0;
}