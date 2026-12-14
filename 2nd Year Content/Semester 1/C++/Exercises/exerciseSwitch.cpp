#include <iostream>
#include <vector>

typedef std::string txt_t;

int main() {
    using std::string;
    using std::cout;
    using std::cin;

    char grade;


    do {
        cout << "Enter a grade (A, B, C, D, F): ";
        cin >> grade;

     switch(grade) {
        case 'A':
            cout << "You did amazing!";
            break;

        case 'B':
            cout << "You did great";
            break;

        case 'C':
            cout << "You did fine!";
            break;

        case 'D':
            cout << "You did poorly";
            break;

        case 'F':
            cout << "You failed!";
            break;

        default:
            cout << "Enter a valid grade";
        } 
        
    }while (grade != 'A' && grade != 'B' && grade != 'C' && grade != 'D' && grade != 'F' );
        return 0;
    }



   
