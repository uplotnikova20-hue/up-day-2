<?php
class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages){
        $this->title = $title;
        $this->author = $author;
        $this->pages = $pages;
        $this->year = $this->validateYear($year);
    }

    private function validateYear(int $y): int
    {
        $currentYear = (int) date('Y');

        if ($y < 1450 || $y > $currentYear) {
            return 0;
        }

        return $y;
    }

    public function getYear(){
        return $this->year;
    }

    public function setYear(int $y){
        $this->year = $this->validateYear($y);
    }

    public function getInfo(): string {
        $yearText = $this->year === 0 ? 'год неизвестен' : $this->year . ' год';
        return "\"{$this->title}\", {$this->author}, {$yearText}, {$this->pages} стр.";
    }

    public function isThick(): bool
    {
        return $this->pages > 500;
    }

}

$books = [
    new Book('Война и мир', 'Л. Н. Толстой', 1869, 1225),
    new Book('Чужак', 'Стивен Кинг', 2018, 450),
    new Book('Древняя рукопись', 'Неизвестный автор', 1200, 640), 
];
foreach ($books as $book) {
    $output = $book->getInfo();

    if ($book->isThick()) {
        $output .= ' — объёмное издание';
    }

    echo $output . "\n";
}