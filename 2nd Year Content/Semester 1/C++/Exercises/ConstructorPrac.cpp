#include <iostream>

using namespace std;

class Car{
    public:
        std::string make;
        std::string model;
        int year;
        std::string color;

    Car(std::string make, std::string model, int year, std::string color){
        this->make = make;
        this->model = model;
        this->year = year;
        this->color = color;
    }

};

int main(){

Car car1("Porsche", "911 GT3RS", 2025, "black");
Car car2("Roll-Royce", "Cullinan", 2025, "black");
Car car3("BMW", "M5", 2023, "black");

cout << car1.make << endl;
cout << car1.model << endl;
cout << car1.year << endl;
cout << car1.color << endl;

cout << endl;

cout << car2.make << endl;
cout << car2.model << endl;
cout << car2.year << endl;
cout << car2.color << endl;


cout << endl;

cout << car3.make << endl;
cout << car3.model << endl;
cout << car3.year << endl;
cout << car3.color << endl;


        
    return 0;
}