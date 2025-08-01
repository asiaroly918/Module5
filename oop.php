<?php

class Book {
    // Private properties
    private $title;
    private $availableCopies ;

    // Constructor to initialize properties
    public function __construct( $title, $availableCopies) {
        $this->title = $title;
        $this->availableCopies = $availableCopies;
    }

    // Getter for title
    public function getTitle() {
        return $this->title;
    }

    // Getter for availableCopies
    public function getAvailableCopies() {
        return $this->availableCopies;
    }

     // Borrow a book (decrease available copies)
    public function borrowBook() {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
            return true;
        } else {
            return false;
        }
    }
 
    // Return a book (increase available copies)
    public function returnBook() {
        $this->availableCopies++;
    }
}

class Member {
    // Private property
    private $name;

    // Constructor to initialize the name
    public function __construct($name) {
        $this->name = $name;
        
    }

    // Getter for name
    public function getName($name) {
        return $this->$name;
    }
}

       // Create 2 books
$book1 = new Book("The Great Gatsby", 5);
$book2 = new Book("To Kill a Mockingbird", 3);
 
// Create 2 members
$member1 = new Member("John Doe");
$member2 = new Member("Jane Smith");
 
// Members borrow books
echo ($borrowbook1); // John Doe borrows The Great Gatsby;
echo ($borrowbook2); // Jane Smith borrows To Kill a Mockingbird";
 
// Print Available Copies with their names
echo "Available Copies of '" . $book1->getTitle() . "': " . $book1->getAvailableCopies() . "\n";
echo "Available Copies of '" . $book2->getTitle() . "': " . $book2->getAvailableCopies() . "\n";
 

?>

             
            

            

    