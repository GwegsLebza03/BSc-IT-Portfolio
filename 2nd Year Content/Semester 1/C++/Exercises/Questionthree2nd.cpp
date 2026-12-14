#include <iostream>
#include <iomanip>
#include <string>
using namespace std;

const double MONTHLY_ADMIN_FEE = 5.00;
const double WITHDRAWAL_CHARGE = 22.50;
const int FREE_WITHDRAWALS = 4;
const double OVERDRAFT_PENALTY = 375.00;

int main() {
    string accountHolder;
    double initialBalance, finalBalance;
    int numWithdrawals;
    double totalWithdrawalAmount = 0.0;
    double withdrawalCharges = 0.0;
    double penalty = 0.0;

    cout << "Enter account holder's name: ";
    getline(cin, accountHolder);

    cout << "Enter current balance (R): ";
    cin >> initialBalance;

    cout << "Enter number of withdrawals: ";
    cin >> numWithdrawals;

    // Input and validate each withdrawal
    for (int i = 1; i <= numWithdrawals; ++i) {
        double amount;
        cout << "Enter withdrawal #" << i << " amount: R";
        cin >> amount;

        if (amount < 0) {
            cout << "Invalid withdrawal amount. Must be positive.\n";
            --i;
            continue;
        }

        totalWithdrawalAmount += amount;
    }

    // Calculate withdrawal charge if applicable
    if (numWithdrawals > FREE_WITHDRAWALS) {
        withdrawalCharges = (numWithdrawals - FREE_WITHDRAWALS) * WITHDRAWAL_CHARGE;
    }

    // Compute final balance after total withdrawals and charges
    finalBalance = initialBalance - totalWithdrawalAmount - MONTHLY_ADMIN_FEE - withdrawalCharges;

    // Apply overdraft penalty if final balance goes below 0
    if (finalBalance < 0) {
        penalty = OVERDRAFT_PENALTY;
        finalBalance -= penalty;
    }

    // Display result
    cout << fixed << setprecision(2);
    cout << "\n====== Capitec Monthly Bank Charges Report ======\n";
    cout << "Account Holder: " << accountHolder << endl;
    cout << "Initial Balance: R" << initialBalance << endl;
    cout << "Number of Withdrawals: " << numWithdrawals << endl;
    cout << "Total Withdrawals: R" << totalWithdrawalAmount << endl;
    cout << "Monthly Admin Fee: R" << MONTHLY_ADMIN_FEE << endl;
    cout << "Withdrawal Charges (After 4 free): R" << withdrawalCharges << endl;
    cout << "Overdraft Penalty: R" << penalty << endl;
    cout << "Final Balance: R" << finalBalance << endl;
    cout << "=================================================\n";

    return 0;
}
