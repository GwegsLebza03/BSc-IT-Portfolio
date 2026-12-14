#include <iostream>
#include <fstream>
#include <sstream>
#include <vector>
#include <string>

using namespace std;

struct Resource {
    string resourceID;
    string resourceName;
    int quantity;
    double unitPrice;
    string location;
};

// Function declarations
void loadResources(vector<Resource>& resources, const string& filename);
void saveResources(const vector<Resource>& resources, const string& filename);
void addResource(vector<Resource>& resources);
void updateResource(vector<Resource>& resources);
void deleteResource(vector<Resource>& resources);
void searchResource(const vector<Resource>& resources);
void displayResource(const Resource& res);
bool resourceExists(const vector<Resource>& resources, const string& id);

int main() {
    const string filename = "resources.txt";
    vector<Resource> resources;

    loadResources(resources, filename);

    int choice;
    do {
        cout << "\nDisaster Relief Resource Management System\n";
        cout << "1. Add New Resource\n2. Update Resource\n3. Delete Resource\n";
        cout << "4. Search Resource\n5. Exit\nChoose an option: ";
        cin >> choice;

        switch (choice) {
            case 1: addResource(resources); break;
            case 2: updateResource(resources); break;
            case 3: deleteResource(resources); break;
            case 4: searchResource(resources); break;
            case 5: saveResources(resources, filename); break;
            default: cout << "Invalid choice. Try again.\n";
        }

        if (choice >= 1 && choice <= 4)
            saveResources(resources, filename); // Save after every change

    } while (choice != 5);

    return 0;
}

// Load resources from file
void loadResources(vector<Resource>& resources, const string& filename) {
    ifstream infile(filename);
    if (!infile) return;

    string line;
    while (getline(infile, line)) {
        stringstream ss(line);
        Resource r;
        getline(ss, r.resourceID, ',');
        getline(ss, r.resourceName, ',');
        ss >> r.quantity;
        ss.ignore();
        ss >> r.unitPrice;
        ss.ignore();
        getline(ss, r.location);
        resources.push_back(r);
    }
    infile.close();
}

// Save resources to file
void saveResources(const vector<Resource>& resources, const string& filename) {
    ofstream outfile(filename);
    for (const auto& r : resources) {
        outfile << r.resourceID << "," << r.resourceName << "," << r.quantity
                << "," << r.unitPrice << "," << r.location << endl;
    }
    outfile.close();
}

// Add a new resource
void addResource(vector<Resource>& resources) {
    Resource r;
    cout << "Enter Resource ID: "; cin >> r.resourceID;

    if (resourceExists(resources, r.resourceID)) {
        cout << "Resource with ID already exists.\n";
        return;
    }

    cout << "Enter Resource Name: "; cin.ignore(); getline(cin, r.resourceName);
    cout << "Enter Quantity: "; cin >> r.quantity;
    cout << "Enter Unit Price: "; cin >> r.unitPrice;
    cout << "Enter Location: "; cin.ignore(); getline(cin, r.location);

    resources.push_back(r);
    cout << "Resource added.\n";
}

// Update an existing resource
void updateResource(vector<Resource>& resources) {
    string id;
    cout << "Enter Resource ID to update: "; cin >> id;

    for (auto& r : resources) {
        if (r.resourceID == id) {
            cout << "Updating " << r.resourceName << ":\n";
            cout << "Enter New Name: "; cin.ignore(); getline(cin, r.resourceName);
            cout << "Enter New Quantity: "; cin >> r.quantity;
            cout << "Enter New Unit Price: "; cin >> r.unitPrice;
            cout << "Enter New Location: "; cin.ignore(); getline(cin, r.location);
            cout << "Resource updated.\n";
            return;
        }
    }
    cout << "Resource not found.\n";
}

// Delete a resource
void deleteResource(vector<Resource>& resources) {
    string id;
    cout << "Enter Resource ID to delete: "; cin >> id;

    for (auto it = resources.begin(); it != resources.end(); ++it) {
        if (it->resourceID == id) {
            resources.erase(it);
            cout << "Resource deleted.\n";
            return;
        }
    }
    cout << "Resource not found.\n";
}

// Search and display a resource
void searchResource(const vector<Resource>& resources) {
    string id;
    cout << "Enter Resource ID to search: "; cin >> id;

    for (const auto& r : resources) {
        if (r.resourceID == id) {
            displayResource(r);
            return;
        }
    }
    cout << "Resource not found.\n";
}

// Display resource details
void displayResource(const Resource& r) {
    cout << "ID: " << r.resourceID << "\nName: " << r.resourceName
         << "\nQuantity: " << r.quantity << "\nUnit Price: " << r.unitPrice
         << "\nLocation: " << r.location << endl;
}

// Check for duplicate ID
bool resourceExists(const vector<Resource>& resources, const string& id) {
    for (const auto& r : resources)
        if (r.resourceID == id) return true;
    return false;
}
