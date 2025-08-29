import os

# Select the directory whose content you want to list
directory = "/TARUN/DDrive/VS Code"

contents = os.listdir(directory)

print("Contents of the directory:")
for item in contents:
    print(item)


