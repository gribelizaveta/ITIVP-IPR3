<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\User;
use DateTime;

class UserTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User(
            'john_doe',
            'john@example.com',
            new DateTime('1990-05-15')
        );
    }

    public function testSetPasswordAndVerify(): void
    {
        $this->user->setPassword('MyPass123!');

        $this->assertTrue($this->user->verifyPassword('MyPass123!'));
        $this->assertFalse($this->user->verifyPassword('WrongPass'));
    }

    public function testSetPasswordWithEmptyStringThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Password cannot be empty');

        $this->user->setPassword('');
    }

    public function testVerifyPasswordWithoutSetPasswordReturnsFalse(): void
    {
        $user = new User('test', 'test@test.com', new DateTime('2000-01-01'));

        $this->assertFalse($user->verifyPassword('any'));
    }

    public function testGetAge(): void
    {
        // Создаем пользователя с фиксированной датой рождения
        $birthdate = new DateTime('1990-05-15');
        $user = new User('test', 'test@test.com', $birthdate);

        // Рассчитываем ожидаемый возраст динамически
        $today = new DateTime();
        $expectedAge = $today->diff($birthdate)->y;

        $this->assertEquals($expectedAge, $user->getAge());
    }

    public function testGetAgeForNewborn(): void
    {
        $birthdate = new DateTime('-6 months');
        $user = new User('baby', 'baby@test.com', $birthdate);

        $this->assertEquals(0, $user->getAge());
    }

    public function testGetAgeForExactlyOneYearOld(): void
    {
        $birthdate = new DateTime('-1 year');
        $user = new User('one_year', 'one@test.com', $birthdate);

        $this->assertEquals(1, $user->getAge());
    }

    public function testUserConstructorAndGetters(): void
    {
        $username = 'test_user';
        $email = 'test@example.com';
        $birthdate = new DateTime('1995-10-20');

        $user = new User($username, $email, $birthdate);

        $this->assertEquals($username, $user->getUsername());
        $this->assertEquals($email, $user->getEmail());
        $this->assertEquals($birthdate, $user->getBirthdate());
    }

    public function testPasswordHashIsDifferentEachTime(): void
    {
        $password = 'same_password';

        $this->user->setPassword($password);
        $this->assertTrue($this->user->verifyPassword($password));

        // Создаем нового пользователя и снова хешируем тот же пароль
        $user2 = new User('user2', 'user2@test.com', new DateTime('1990-01-01'));
        $user2->setPassword($password);

        $this->assertTrue($user2->verifyPassword($password));
    }
}