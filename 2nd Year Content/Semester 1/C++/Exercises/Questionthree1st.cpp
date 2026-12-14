#include <iostream>
#include <string>
#include <ctime>

using namespace std;

// Base class
class Book {
protected:
    static int idCounter;
    int bookID;
    string title;
    string author;
    string publisher;
    string ISBN;

public:
    Book() {
        bookID = ++idCounter;
    }

    void getBookInfo() {
        cin.ignore();
        cout << "Enter Title: ";
        getline(cin, title);
        cout << "Enter Author: ";
        getline(cin, author);
        cout << "Enter Publisher: ";
        getline(cin, publisher);
        cout << "Enter ISBN: ";
        getline(cin, ISBN);
    }

    void displayBookInfo() const {
        cout << "Book ID: " << bookID << "\nTitle: " << title
             << "\nAuthor: " << author << "\nPublisher: " << publisher
             << "\nISBN: " << ISBN << endl;
    }

    int getBookID() const {
        return bookID;
    }
};

int Book::idCounter = 0;

// Derived class
class LibraryBook : public Book {
private:
    bool isAvailable;
    int borrowDays;
    int overdueDays;

public:
    LibraryBook() : isAvailable(true), borrowDays(0), overdueDays(0) {}

    void getStatus() {
        char status;
        cout << "Is the book borrowed? (y/n): ";
        cin >> status;

        if (status == 'y' || status == 'Y') {
            isAvailable = false;
            cout << "Enter days the book was borrowed: ";
            cin >> borrowDays;
            cout << "Enter number of overdue days (if any): ";
            cin >> overdueDays;
        } else {
            isAvailable = true;
            borrowDays = 0;
            overdueDays = 0;
        }
    }

    void calculateFine() {
        if (!isAvailable && overdueDays > 0) {
            double fine = overdueDays * 2.0; // e.g., R2 per overdue day
            cout << "Overdue Fine: R" << fine << endl;
        } else {
            cout << "No fine applicable." << endl;
        }
    }

    void displayStatus() const {
        cout << "Availability: " << (isAvailable ? "Available" : "Borrowed") << endl;
    }
};

// Main driver
int main() {
    LibraryBook books[10];
    int choice;

    do {
        cout << "\nLibrary Management Menu\n";
        cout << "1. Enter Book Info\n2. Check Status\n3. Calculate Fine\n4. Display Book Info\n5. Exit\n";
        cout << "Enter choice: ";
        cin >> choice;

        int index;
        switch (choice) {
            case 1:
                cout << "Enter index (0-9): ";
                cin >> index;
                if (index >= 0 && index < 10)
                    books[index].getBookInfo();
                else
                    cout << "Invalid index.\n";
                break;

            case 2:
                cout << "Enter index (0-9): ";
                cin >> index;
                if (index >= 0 && index < 10)
                    books[index].getStatus();
                else
                    cout << "Invalid index.\n";
                break;

            case 3:
                cout << "Enter index (0-9): ";
                cin >> index;
                if (index >= 0 && index < 10)
                    books[index].calculateFine();
                else
                    cout << "Invalid index.\n";
                break;

            case 4:
                cout << "Enter index (0-9): ";
                cin >> index;
                if (index >= 0 && index < 10) {
                    books[index].displayBookInfo();
                    books[index].displayStatus();
                } else {
                    cout << "Invalid index.\n";
                }
                break;

            case 5:
                cout << "Exiting program.\n";
                break;

            default:
                cout << "Invalid choice.\n";
        }

    } while (choice != 5);

    return 0;
}
