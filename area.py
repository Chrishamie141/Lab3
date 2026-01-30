import sys

if len(sys.argv) != 3:
    print("Error: Two values (length and width) are required.")
    sys.exit(1)

try:
    length = float(sys.argv[1])
    width = float(sys.argv[2])
except ValueError:
    print("Error: Please enter valid numeric values.")
    sys.exit(1)

area = length * width
print("The area of the rectangle is {}.".format(area))
