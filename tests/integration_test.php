<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$suffix = bin2hex(random_bytes(5));
$userId = null;
$eventId = null;
try {
    $userId = $userModel->create(
        'Eventora integration test',
        'integration-' . $suffix . '@example.test',
        password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)
    );
    $resetToken = $passwordResetModel->issueForEmail('integration-' . $suffix . '@example.test');
    if ($resetToken === null || !$passwordResetModel->isValid($resetToken)) {
        throw new RuntimeException('Password reset token was not issued or validated.');
    }
    $tokenStatement = $pdo->prepare(
        'SELECT token_hash FROM password_reset_tokens WHERE user_id = :user_id'
    );
    $tokenStatement->execute(['user_id' => $userId]);
    $storedTokenHash = $tokenStatement->fetchColumn();
    if (!is_string($storedTokenHash) || !hash_equals(hash('sha256', $resetToken), trim($storedTokenHash))) {
        throw new RuntimeException('Password reset token was not stored as a SHA-256 hash.');
    }
    if ($passwordResetModel->issueForEmail('integration-' . $suffix . '@example.test') !== null) {
        throw new RuntimeException('Password reset requests were not rate limited.');
    }
    if ($passwordResetModel->resetPassword(str_repeat('a', 64), password_hash('invalid-token-password', PASSWORD_DEFAULT))) {
        throw new RuntimeException('An invalid password reset token was accepted.');
    }
    $expireStatement = $pdo->prepare(
        'UPDATE password_reset_tokens SET expires_at = CURRENT_TIMESTAMP - INTERVAL \'1 minute\' WHERE user_id = :user_id'
    );
    $expireStatement->execute(['user_id' => $userId]);
    if ($passwordResetModel->isValid($resetToken)) {
        throw new RuntimeException('An expired password reset token was accepted.');
    }

    $restoreExpiryStatement = $pdo->prepare(
        'UPDATE password_reset_tokens SET expires_at = CURRENT_TIMESTAMP + INTERVAL \'1 hour\' WHERE user_id = :user_id'
    );
    $restoreExpiryStatement->execute(['user_id' => $userId]);
    $newPassword = 'new-test-password-' . $suffix;
    if (!$passwordResetModel->resetPassword($resetToken, password_hash($newPassword, PASSWORD_DEFAULT))) {
        throw new RuntimeException('A valid password reset token was not accepted.');
    }
    $updatedUser = $userModel->findByEmail('integration-' . $suffix . '@example.test');
    if ($updatedUser === null || !password_verify($newPassword, (string) $updatedUser['password_hash'])) {
        throw new RuntimeException('Password reset did not store the new password hash.');
    }
    if ($passwordResetModel->resetPassword($resetToken, password_hash('reused-token-password', PASSWORD_DEFAULT))) {
        throw new RuntimeException('A password reset token was accepted more than once.');
    }
    $eventId = $eventModel->create([
        'title' => 'Integration event ' . $suffix,
        'description' => 'Temporary record for the integration test.',
        'event_date' => (new DateTimeImmutable('+5 days'))->format('Y-m-d H:i:sP'),
        'location' => 'Test venue',
        'category' => 'Технологии',
        'price' => '12.50',
        'capacity' => 10,
        'accessible' => false,
    ], $userId);

    $bookingModel->create($userId, $eventId, 2);
    $event = $eventModel->find($eventId);
    $bookings = $bookingModel->forUser($userId);
    if ($event === null || (int) $event['available_tickets'] !== 8 || count($bookings) !== 1) {
        throw new RuntimeException('Booking did not atomically update inventory and booking history.');
    }

    $bookingModel->cancel((int) $bookings[0]['id'], $userId);
    $event = $eventModel->find($eventId);
    if ($event === null || (int) $event['available_tickets'] !== 10) {
        throw new RuntimeException('Cancellation did not restore ticket inventory.');
    }
    $eventModel->update($eventId, [
        'title' => 'Updated integration event ' . $suffix,
        'description' => 'Updated temporary test record.',
        'event_date' => (new DateTimeImmutable('+6 days'))->format('Y-m-d H:i:sP'),
        'location' => 'Updated test venue',
        'category' => 'Технологии',
        'price' => '15.00',
        'capacity' => 12,
        'accessible' => true,
    ]);
    $event = $eventModel->find($eventId);
    if ($event === null || (int) $event['capacity'] !== 12 || (int) $event['available_tickets'] !== 12) {
        throw new RuntimeException('Event update did not persist its new data and capacity.');
    }
    echo "Database integration tests passed: password reset, create, book, cancel, update.\n";
} finally {
    if ($eventId !== null) {
        $statement = $pdo->prepare('DELETE FROM bookings WHERE event_id = :id');
        $statement->execute(['id' => $eventId]);
        $statement = $pdo->prepare('DELETE FROM events WHERE id = :id');
        $statement->execute(['id' => $eventId]);
    }
    if ($userId !== null) {
        $statement = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $userId]);
    }
}
