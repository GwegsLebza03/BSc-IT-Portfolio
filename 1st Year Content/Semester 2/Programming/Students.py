class Person:
    def __init__(self, name, age, person_id):
        self.name = name
        self.age = age
        self.id = person_id
    
    def __str__(self):
        return f"{self.name} (ID: {self.id}, Age: {self.age})"

class Student(Person):
    def __init__(self, name, age, person_id, major):
        super().__init__(name, age, person_id)
        self.major = major
        self.enrolled_courses = []
    
    def enrol(self, course):
        if course.add_student(self):
            self.enrolled_courses.append(course)
            print(f"{self.name} successfully enrolled in {course.name}.")
        else:
            print(f"Cannot enroll {self.name} in {course.name}. The course is full.")
    
    def drop(self, course):
        if course in self.enrolled_courses:
            course.remove_student(self)
            self.enrolled_courses.remove(course)
            print(f"{self.name} successfully dropped {course.name}.")
        else:
            print(f"{self.name} is not enrolled in {course.name}.")
    
    def __str__(self):
        return f"Student: {self.name}, Major: {self.major}, Enrolled in: {[course.name for course in self.enrolled_courses]}"

class Professor(Person):
    def __init__(self, name, age, person_id, department):
        super().__init__(name, age, person_id)
        self.department = department
        self.courses_teaching = []
    
    def assign_course(self, course):
        self.courses_teaching.append(course)
        course.professor = self
        print(f"{self.name} has been assigned to teach {course.name}.")
    
    def __str__(self):
        return f"Professor: {self.name}, Department: {self.department}, Teaching: {[course.name for course in self.courses_teaching]}"

class Course:
    def __init__(self, course_code, name, max_capacity):
        self.course_code = course_code
        self.name = name
        self.max_capacity = max_capacity
        self.professor = None
        self.enrolled_students = []
    
    def add_student(self, student):
        if len(self.enrolled_students) < self.max_capacity:
            self.enrolled_students.append(student)
            return True
        return False
    
    def remove_student(self, student):
        if student in self.enrolled_students:
            self.enrolled_students.remove(student)
            return True
        return False
    
    def __str__(self):
        professor_name = self.professor.name if self.professor else "No professor assigned"
        return f"Course: {self.name} (Code: {self.course_code}, Professor: {professor_name}, Enrolled Students: {len(self.enrolled_students)}/{self.max_capacity})"

class University:
    def __init__(self, name):
        self.name = name
        self.courses = []
        self.students = []
        self.professors = []
    
    def add_course(self, course):
        self.courses.append(course)
    
    def add_student(self, student):
        self.students.append(student)
    
    def add_professor(self, professor):
        self.professors.append(professor)
    
    def get_course(self, course_code):
        for course in self.courses:
            if course.course_code == course_code:
                return course
        return None
    
    def __str__(self):
        return f"University: {self.name}, Courses: {len(self.courses)}, Students: {len(self.students)}, Professors: {len(self.professors)}"

def demo():
    university = University("Tech University")
    
   
    prof1 = Professor("Dr. Ramaswika", 45, "P001", "Computer Science")
    prof2 = Professor("Dr. Mashina", 50, "P002", "Mathematics")
    
    
    university.add_professor(prof1)
    university.add_professor(prof2)
    
    
    course1 = Course("CS101", "Introduction to Computer Science", 3)
    course2 = Course("MATH101", "Calculus I", 2)
    
    
    prof1.assign_course(course1)
    prof2.assign_course(course2)
    
    
    university.add_course(course1)
    university.add_course(course2)
    
   
    student1 = Student("Thato Muushi", 20, "S001", "Computer Science")
    student2 = Student("Giselle Hendricks", 21, "S002", "Mathematics")
    student3 = Student("Molefe Scoma'tseka", 22, "S003", "Computer Science")
    
   
    university.add_student(student1)
    university.add_student(student2)
    university.add_student(student3)
    
    
    student1.enrol(course1)
    student2.enrol(course2)
    student3.enrol(course1)
    
    
    student3.enrol(course2)
    
    
    student1.drop(course1)
    
    
    print("\n--- Current State ---")
    print(university)
    print(course1)
    print(course2)
    print(student1)
    print(student2)
    print(student3)
    print(prof1)
    print(prof2)

# dont forget brakets to run
demo()

