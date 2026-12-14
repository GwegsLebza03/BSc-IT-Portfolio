import tkinter as tk
from tkinter import messagebox, ttk
import sqlite3


conn = sqlite3.connect('inventory.db')
c = conn.cursor()
c.execute('''CREATE TABLE IF NOT EXISTS products
             (id INTEGER PRIMARY KEY, name TEXT, description TEXT, quantity INTEGER, price REAL)''')
conn.commit()

# Functions for database operations
def add_product():
    name = entry_name.get()
    description = entry_description.get()
    quantity = entry_quantity.get()
    price = entry_price.get()
    if name and description and quantity.isdigit() and price.replace('.', '', 1).isdigit():
        c.execute("INSERT INTO products (name, description, quantity, price) VALUES (?, ?, ?, ?)",
                  (name, description, int(quantity), float(price)))
        conn.commit()
        messagebox.showinfo("Success", "Product added successfully")
        view_products()
    else:
        messagebox.showerror("Error", "Invalid input")

def update_product():
    selected = tree.selection()
    if selected:
        item = tree.item(selected)
        product_id = item['values'][0]
        name = entry_name.get()
        description = entry_description.get()
        quantity = entry_quantity.get()
        price = entry_price.get()
        if name and description and quantity.isdigit() and price.replace('.', '', 1).isdigit():
            c.execute("UPDATE products SET name=?, description=?, quantity=?, price=? WHERE id=?",
                      (name, description, int(quantity), float(price), product_id))
            conn.commit()
            messagebox.showinfo("Success", "Product updated successfully")
            view_products()
        else:
            messagebox.showerror("Error", "Invalid input")
    else:
        messagebox.showerror("Error", "No product selected")

def delete_product():
    selected = tree.selection()
    if selected:
        item = tree.item(selected)
        product_id = item['values'][0]
        c.execute("DELETE FROM products WHERE id=?", (product_id,))
        conn.commit()
        messagebox.showinfo("Success", "Product deleted successfully")
        view_products()
    else:
        messagebox.showerror("Error", "No product selected")

def view_products():
    for row in tree.get_children():
        tree.delete(row)
    for row in c.execute("SELECT * FROM products"):
        tree.insert("", "end", values=row)
    total_products.set(f"Total products: {len(tree.get_children())}")

# GUI
root = tk.Tk()
root.title("Inventory Management System")

tk.Label(root, text="Name").grid(row=0, column=0)
entry_name = tk.Entry(root)
entry_name.grid(row=0, column=1)

tk.Label(root, text="Description").grid(row=1, column=0)
entry_description = tk.Entry(root)
entry_description.grid(row=1, column=1)

tk.Label(root, text="Quantity").grid(row=2, column=0)
entry_quantity = tk.Entry(root)
entry_quantity.grid(row=2, column=1)

tk.Label(root, text="Price").grid(row=3, column=0)
entry_price = tk.Entry(root)
entry_price.grid(row=3, column=1)

tk.Button(root, text="Add Product", command=add_product).grid(row=4, column=0)
tk.Button(root, text="Update Product", command=update_product).grid(row=4, column=1)
tk.Button(root, text="Delete Product", command=delete_product).grid(row=4, column=2)

tree = ttk.Treeview(root, columns=("ID", "Name", "Description", "Quantity", "Price"), show="headings")
tree.heading("ID", text="ID")
tree.heading("Name", text="Name")
tree.heading("Description", text="Description")
tree.heading("Quantity", text="Quantity")
tree.heading("Price", text="Price")
tree.grid(row=5, column=0, columnspan=3)

scrollbar = tk.Scrollbar(root, orient="vertical", command=tree.yview)
scrollbar.grid(row=5, column=3, sticky="ns")
tree.configure(yscrollcommand=scrollbar.set)

total_products = tk.StringVar()
tk.Label(root, textvariable=total_products).grid(row=6, column=0, columnspan=3)

view_products()
root.mainloop()

