<?php

/**
 * Sample usage of all MyIterator methods.
 * This demonstrates how to use each method of the MyIterator class.
 */

require_once 'iterator.php'; // Include the MyIterator class

// Create an instance of MyIterator
$items = ["apple", "banana", "cherry", "date"];
$iterator = new MyIterator($items);

echo "=== Demonstrating MyIterator Methods ===\n\n";

// 1. Using rewind() to reset the iterator to the beginning
echo "1. rewind() - Reset iterator to beginning\n";
$iterator->rewind();
echo "Iterator reset to start.\n\n";

// 2. Using valid() to check if current position is valid
echo "2. valid() - Check if current position is valid\n";
while ($iterator->valid()) {
    echo "Position is valid.\n";
    break; // Just check once for demo
}
echo "\n";

// 3. Using current() to get the current item
echo "3. current() - Get current item\n";
$iterator->rewind(); // Ensure we're at the start
echo "Current item: " . $iterator->current() . "\n\n";

// 4. Using key() to get the current key/position
echo "4. key() - Get current key/position\n";
echo "Current key: " . $iterator->key() . "\n\n";

// 5. Using next() to move to the next item
echo "5. next() - Move to next item\n";
$iterator->next();
echo "Moved to next item. Current item: " . $iterator->current() . "\n";
echo "Current key: " . $iterator->key() . "\n\n";

// 6. Complete iteration using all methods
echo "6. Complete iteration using all methods manually\n";
$iterator->rewind(); // Reset to beginning
while ($iterator->valid()) {
    echo "Key: " . $iterator->key() . ", Value: " . $iterator->current() . "\n";
    $iterator->next();
}
echo "\n";

// 7. Using in foreach loop (automatic usage of methods)
echo "7. Using iterator in foreach loop (automatic method calls)\n";
foreach ($iterator as $key => $value) {
    echo "Key: $key, Value: $value\n";
}
echo "\n";

// 8. Demonstrating edge cases
echo "8. Edge cases\n";
$iterator->rewind();
echo "At start - Valid: " . ($iterator->valid() ? 'true' : 'false') . "\n";

// Move to end
while ($iterator->valid()) {
    $iterator->next();
}
echo "At end - Valid: " . ($iterator->valid() ? 'true' : 'false') . "\n";
echo "Trying to get current at end: " . ($iterator->valid() ? $iterator->current() : 'N/A') . "\n\n";

echo "=== End of MyIterator Methods Demo ===";
