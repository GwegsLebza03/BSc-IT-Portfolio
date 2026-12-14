#include <iostream>
#include <cmath>
#include <cstdlib>
#include <ctime>

using namespace std;

struct Expression {
    int A, B, C, D;
};

// Function declarations
double evaluateExpression(Expression* expr, int x);
void computeStatistics(double* values, int size, double& mean, double& stddev, double& posSum, double& negSum);
double applyTransformation(double val, double (*func)(double));
double recursiveSum(double* ptr, int size);
void swapArrays(double** a, double** b);

int main() {
    srand(static_cast<unsigned>(time(0)));
    int n;

    cout << "Enter the number of expressions: ";
    cin >> n;

    Expression* expressions = new Expression[n];
    int xCount = n + 11;  // x from -10 to n-1
    double* values = new double[xCount];
    
    // Populate expressions using pointer arithmetic
    for (Expression* e = expressions; e < expressions + n; ++e) {
        e->A = rand() % 101 - 50;
        e->B = rand() % 101 - 50;
        e->C = rand() % 101 - 50;
        e->D = rand() % 101 - 50;
    }

    // Evaluate expressions for x = -10 to n-1
    double* valPtr = values;
    for (int x = -10; x < n; ++x, ++valPtr) {
        Expression* e = expressions + (x + 10) % n;
        *valPtr = evaluateExpression(e, x);
    }

    // Compute statistics
    double mean = 0, stddev = 0, posSum = 0, negSum = 0;
    computeStatistics(values, xCount, mean, stddev, posSum, negSum);
    cout << "Mean: " << mean << "\nStandard Deviation: " << stddev << "\nSum of Positives: " << posSum << "\nSum of Negatives: " << negSum << endl;

    // Transformation options
    cout << "\nChoose a transformation (1 = sqrt, 2 = log, 3 = inverse): ";
    int choice;
    cin >> choice;

    double (*transform)(double) = nullptr;
    switch (choice) {
        case 1: transform = sqrt; break;
        case 2: transform = log; break;
        case 3: transform = [](double x) -> double { return 1.0 / x; }; break;
        default: cout << "Invalid choice.\n"; break;
    }

    if (transform) {
    for (double* ptr = values; ptr < values + xCount; ++ptr) {
        bool valid = false;

        if (choice == 1 && *ptr > 0) valid = true;               // sqrt
        else if (choice == 2 && *ptr > 0) valid = true;          // log
        else if (choice == 3 && *ptr != 0) valid = true;         // inverse

        if (valid) {
            *ptr = applyTransformation(*ptr, transform);
        }
    }
}


    // Recursive sum
    double totalSum = recursiveSum(values, xCount);
    cout << "Recursive sum: " << totalSum << endl;

    // Swap arrays demonstration
    double* anotherArray = new double[xCount];
    for (int i = 0; i < xCount; ++i) *(anotherArray + i) = i;

    swapArrays(&values, &anotherArray);
    cout << "Arrays swapped. First value in new values array: " << *values << endl;

    // Free memory
    delete[] expressions;
    delete[] values;
    delete[] anotherArray;

    return 0;
}

// Function definitions

double evaluateExpression(Expression* expr, int x) {
    return expr->A * x * x + expr->B * sin(expr->C * x) + expr->D;
}

void computeStatistics(double* values, int size, double& mean, double& stddev, double& posSum, double& negSum) {
    double sum = 0;
    for (double* ptr = values; ptr < values + size; ++ptr) {
        sum += *ptr;
        if (*ptr > 0) posSum += *ptr;
        else if (*ptr < 0) negSum += *ptr;
    }
    mean = sum / size;

    double sqDiffSum = 0;
    for (double* ptr = values; ptr < values + size; ++ptr) {
        sqDiffSum += (*ptr - mean) * (*ptr - mean);
    }
    stddev = sqrt(sqDiffSum / size);
}

double applyTransformation(double val, double (*func)(double)) {
    return func(val);
}

double recursiveSum(double* ptr, int size) {
    if (size == 0) return 0;
    return *ptr + recursiveSum(ptr + 1, size - 1);
}

void swapArrays(double** a, double** b) {
    double* temp = *a;
    *a = *b;
    *b = temp;
}
