#include <iostream>
#include <vector>

typedef std::string txt_t;

int main() {
    using std::string;
    using std::cout;
    using std::cin;
    
    int num;

    cout << "Enter # from 1-10: ";
    cin >> num;

    if (num >= 1 && num <= 10) {
        cout << "Nice your number is " << ((num % 2 == 0)? "Even" : "Odd") << '\n';
    
    }
    else{
        cout << "enter valid number";
    }

    return 0;
}