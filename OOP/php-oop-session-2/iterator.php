<?php

/**
 * A custom iterator class that implements the Iterator interface.
 * This class allows iteration over an array of items, providing methods
 * to traverse the collection.
 *
 * @example
 * $iterator = new MyIterator(["a", "b", "c"]);
 * foreach ($iterator as $item) {
 *     echo $item; // Outputs: abc
 * }
 */
class MyIterator implements Iterator
{
    /**
     * Array of items to iterate over.
     * @var array
     */
    private $items = [];

    /**
     * Current position in the array.
     * @var int
     */
    private $pointer = 0;

    /**
     * Constructor to initialize the iterator with an array of items.
     * Uses array_values() to ensure numeric keys.
     *
     * @param array $items The array of items to iterate over.
     */
    public function __construct($items)
    {
        // array_values() makes sure that the keys are numbers
        $this->items = array_values($items);
    }

    /**
     * Returns the current item in the iteration.
     *
     * @return mixed The current item.
     */
    public function current(): mixed
    {
        return $this->items[$this->pointer];
    }

    /**
     * Returns the current key (pointer) in the iteration.
     *
     * @return mixed The current key.
     */
    public function key(): mixed
    {
        return $this->pointer;
    }

    /**
     * Moves the pointer to the next item.
     *
     * @return void
     */
    public function next(): void
    {
        $this->pointer++;
    }

    /**
     * Rewinds the pointer to the beginning of the iteration.
     *
     * @return void
     */
    public function rewind(): void
    {
        $this->pointer = 0;
    }

    /**
     * Checks if the current pointer position is valid.
     *
     * @return bool True if the pointer is within bounds, false otherwise.
     */
    public function valid(): bool
    {
        // count() indicates how many items are in the list
        return $this->pointer < count($this->items);
    }
}

/**
 * A function that prints all items from an iterable.
 * It uses a foreach loop to iterate over the provided iterable.
 *
 * @param iterable $myIterable The iterable to print items from.
 * @return void
 *
 * @example
 * $iterator = new MyIterator(["a", "b", "c"]);
 * printIterable($iterator); // Outputs: abc
 */
function printIterable(iterable $myIterable)
{
    foreach ($myIterable as $item) {
        echo $item;
    }
}

// Use the iterator as an iterable
$iterator = new MyIterator(["a", "b", "c"]);
printIterable($iterator);
