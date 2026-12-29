<?php
function average(array $marks): float
{
    if ($marks === []) {
        throw new InvalidArgumentException('No marks are given');
    }
    return array_sum($marks) / count($marks);
}

foreach ([[60, 80], [], 'text'] as $data) {
    try {
        $result = average($data);
        echo "Average: $result\n";
    } catch (InvalidArgumentException $error) {
        echo $error->getMessage(), "\n";
    } catch (TypeError) {
        echo "An array is needed\n";
    } finally {
        echo "Checked\n";
    }
}
