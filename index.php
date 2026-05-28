<?php

function loadBooks() {

    $output = "";

    // Load XML file
    $xml = simplexml_load_file("books.xml");

    // Check if XML loads correctly
    if ($xml === false) {

        $output .= "<tr>";
        $output .= "<td colspan='3'>Failed to load XML data.</td>";
        $output .= "</tr>";

    } else {

        // Loop through books
        foreach($xml->book as $book) {

            $output .= "<tr>";
            $output .= "<td>" . $book->title . "</td>";
            $output .= "<td>" . $book->author . "</td>";
            $output .= "<td>$" . $book->price . "</td>";
            $output .= "</tr>";
        }
    }

    return $output;
}

?>