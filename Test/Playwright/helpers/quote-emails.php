<?php declare(strict_types=1);

use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\ResourceConnection;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$emails = array_slice($_SERVER['argv'] ?? [], 1);
foreach ($emails as $email) {
    if (!preg_match('/^[a-z0-9.+-]+@example\.com$/', $email)) {
        fwrite(STDERR, 'Invalid email: ' . $email . PHP_EOL);
        exit(2);
    }
}

if ($emails === []) {
    fwrite(STDERR, 'Usage: php quote-emails.php email [email ...]' . PHP_EOL);
    exit(2);
}

$root = (string)getcwd();
require $root . '/app/bootstrap.php';

$resource = Bootstrap::create($root, $_SERVER)->getObjectManager()->get(ResourceConnection::class);
$connection = $resource->getConnection();
$select = $connection->select()
    ->from($resource->getTableName('quote'), ['customer_email'])
    ->where('is_active = ?', 1)
    ->where('customer_email IN (?)', $emails);

echo json_encode(array_values($connection->fetchCol($select)));
