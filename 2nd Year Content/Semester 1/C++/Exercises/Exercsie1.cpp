#include <iostream>


int main() {

    using std::cout;
    using std::cin;

    int x;
    int y;
   

    cout << "Enter the 1st number:  ";
    cin >> x;

    cout << "Enter the 2nd number: ";
    cin >> y;

    //comp reads from top to bottom, if it was at the top it will give random answers
    int sum = x + y;

    cout << "Your sum is: " << sum;


    return 0;
}