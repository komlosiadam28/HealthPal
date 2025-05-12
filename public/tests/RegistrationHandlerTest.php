<?php
use PHPUnit\Framework\TestCase;
require_once 'register.php';

class RegistrationHandlerTest extends TestCase {
    private $registrationHandler;
    private $mockDatabase;
    private $mockUserModel;
    private $mockGenderModel;
    private $mockActivityModel;
    private $mockGoalModel;

    protected function setUp(): void {
        $this->registrationHandler = $this->getMockBuilder(RegistrationHandler::class)
            ->onlyMethods(['showError', 'showSuccess'])
            ->getMock();
        $this->mockDatabase = $this->createMock(Database::class);
        $this->mockUserModel = $this->createMock(User::class);
        $this->mockGenderModel = $this->createMock(Gender::class);
        $this->mockActivityModel = $this->createMock(Activity::class);
        $this->mockGoalModel = $this->createMock(Goal::class);
        $reflectionClass = new ReflectionClass(RegistrationHandler::class);
        
        $databaseProperty = $reflectionClass->getProperty('database');
        $databaseProperty->setAccessible(true);
        $databaseProperty->setValue($this->registrationHandler, $this->mockDatabase);

        $userModelProperty = $reflectionClass->getProperty('userModel');
        $userModelProperty->setAccessible(true);
        $userModelProperty->setValue($this->registrationHandler, $this->mockUserModel);

        $genderModelProperty = $reflectionClass->getProperty('genderModel');
        $genderModelProperty->setAccessible(true);
        $genderModelProperty->setValue($this->registrationHandler, $this->mockGenderModel);

        $activityModelProperty = $reflectionClass->getProperty('activityModel');
        $activityModelProperty->setAccessible(true);
        $activityModelProperty->setValue($this->registrationHandler, $this->mockActivityModel);

        $goalModelProperty = $reflectionClass->getProperty('goalModel');
        $goalModelProperty->setAccessible(true);
        $goalModelProperty->setValue($this->registrationHandler, $this->mockGoalModel);
        $_SERVER['REQUEST_METHOD'] = 'POST';
    }

    protected function tearDown(): void {
        $_POST = []; 
        $_SERVER['REQUEST_METHOD'] = null;
    }
    public function testNoFormDataSubmitted(): void {
        $_POST = [];
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('Kérjük töltsd ki az összes mezőt!');

        $this->registrationHandler->processRegistration();
    }
    public function testNonPostRequest(): void {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $this->setUpValidPostData();
        $this->registrationHandler
            ->expects($this->never())
            ->method('showError');

        $this->registrationHandler
            ->expects($this->never())
            ->method('showSuccess');

        $this->registrationHandler->processRegistration();
    }
    public function testGetBooleanValue(): void {
        $reflectionClass = new ReflectionClass(RegistrationHandler::class);
        $method = $reflectionClass->getMethod('getBooleanValue');
        $method->setAccessible(true);
        $registrationHandler = new RegistrationHandler();
        $medAllergiesMapping = ['yes' => 1, 'not_sure' => 2, 'no' => 0];
        $this->assertEquals(1, $method->invokeArgs($registrationHandler, ['yes', $medAllergiesMapping]));
        $this->assertEquals(2, $method->invokeArgs($registrationHandler, ['not_sure', $medAllergiesMapping]));
        $this->assertEquals(0, $method->invokeArgs($registrationHandler, ['no', $medAllergiesMapping]));
        $this->assertEquals(0, $method->invokeArgs($registrationHandler, ['invalid', $medAllergiesMapping]));
        $medicationsMapping = ['yes' => 1, 'occasionally' => 2, 'no' => 0];
        $this->assertEquals(1, $method->invokeArgs($registrationHandler, ['yes', $medicationsMapping]));
        $this->assertEquals(2, $method->invokeArgs($registrationHandler, ['occasionally', $medicationsMapping]));
        $this->assertEquals(0, $method->invokeArgs($registrationHandler, ['no', $medicationsMapping]));
        $this->assertEquals(0, $method->invokeArgs($registrationHandler, ['invalid', $medicationsMapping]));
    }
    public function testMappingFailures(): void {
        $this->setUpValidPostData();
        $this->mockGenderModel
            ->expects($this->once())
            ->method('getGenderIdByName')
            ->with('Férfi')
            ->willReturn(-1);

        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('Hiba történt a nem meghatározása során!');

        $this->registrationHandler->processRegistration();
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $this->mockGenderModel
            ->expects($this->once())
            ->method('getGenderIdByName')
            ->with('Férfi')
            ->willReturn(1);

        $this->mockActivityModel
            ->expects($this->once())
            ->method('getActivityIdByName')
            ->with('Normál')
            ->willReturn(-1);

        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('Hiba történt az aktivitás meghatározása során!');

        $this->registrationHandler->processRegistration();
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $this->mockGenderModel
            ->expects($this->once())
            ->method('getGenderIdByName')
            ->with('Férfi')
            ->willReturn(1);

        $this->mockActivityModel
            ->expects($this->once())
            ->method('getActivityIdByName')
            ->with('Normál')
            ->willReturn(2);

        $this->mockGoalModel
            ->expects($this->once())
            ->method('getGoalIdByName')
            ->with('Csak nyomonkövetés')
            ->willReturn(-1);

        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('Hiba történt a cél meghatározása során!');

        $this->registrationHandler->processRegistration();
    }
    public function testRegistrationDatabaseFailure(): void {
        $this->setUpValidPostData();
        $this->mockUserModel
            ->expects($this->once())
            ->method('isEmailUniqueByEmail')
            ->with('test@example.com')
            ->willReturn(true);

        $this->mockGenderModel
            ->expects($this->once())
            ->method('getGenderIdByName')
            ->with('Férfi')
            ->willReturn(1);

        $this->mockActivityModel
            ->expects($this->once())
            ->method('getActivityIdByName')
            ->with('Normál')
            ->willReturn(2);

        $this->mockGoalModel
            ->expects($this->once())
            ->method('getGoalIdByName')
            ->with('Csak nyomonkövetés')
            ->willReturn(3);
        $this->mockDatabase
            ->expects($this->once())
            ->method('query')
            ->willThrowException(new Exception('Database error'));

        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('Hiba történt a regisztráció során!');

        $this->registrationHandler->processRegistration();
    }
    private function setUpValidPostData(): void {
        $_POST = [
            'username' => 'testuser123',
            'email' => 'test@example.com',
            'birthday' => '1990-01-01',
            'gender' => 'male',
            'password' => 'StrongPass123!',
            'passwordConfirmation' => 'StrongPass123!',
            'height' => '180',
            'weight' => '75',
            'exerciseFrequency' => 'occasionally',
            'goal' => 'monitoring',
            'allergy' => 'no',
            'medAllergies' => 'no',
            'medications' => 'no',
            'healthConditions' => 'no',
            'chronicDisease' => 'no',
            'terms' => 'on',
            'data_protection' => 'on',
            'newsletter' => 'on'
        ];
    }
    public function testSuccessfulRegistration(): void {
        $this->setUpValidPostData();
        $this->mockUserModel
            ->expects($this->once())
            ->method('isEmailUniqueByEmail')
            ->with('test@example.com')
            ->willReturn(true);

        $this->mockUserModel
            ->expects($this->once())
            ->method('getUserIdByEmail')
            ->with('test@example.com')
            ->willReturn(1);

        $this->mockGenderModel
            ->expects($this->once())
            ->method('getGenderIdByName')
            ->with('Férfi')
            ->willReturn(1);

        $this->mockActivityModel
            ->expects($this->once())
            ->method('getActivityIdByName')
            ->with('Normál')
            ->willReturn(2);

        $this->mockGoalModel
            ->expects($this->once())
            ->method('getGoalIdByName')
            ->with('Csak nyomonkövetés')
            ->willReturn(3);

        $this->mockDatabase
            ->expects($this->exactly(3))
            ->method('query');
        $this->registrationHandler
            ->expects($this->once())
            ->method('showSuccess');
        $this->registrationHandler->processRegistration();
    }
    public function testInvalidUsername(string $username, string $expectedErrorMessage): void {
        $this->setUpValidPostData();
        $_POST['username'] = $username;
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with($expectedErrorMessage);

        $this->registrationHandler->processRegistration();
    }
    public function invalidUsernameProvider(): array {
        return [
            ['ab', 'A felhasználónévnek 3 és 255 karakter között kell lennie!'],
            [str_repeat('a', 256), 'A felhasználónévnek 3 és 255 karakter között kell lennie!']
        ];
    }
    public function testInvalidEmail(string $email, string $expectedErrorMessage): void {
        $this->setUpValidPostData();
        $_POST['email'] = $email;
        $this->mockUserModel
            ->expects($this->any())
            ->method('isEmailUniqueByEmail')
            ->willReturn(true);
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with($expectedErrorMessage);

        $this->registrationHandler->processRegistration();
    }
    public function invalidEmailProvider(): array {
        return [
            ['short', 'Az email címnek valós email címnek kell lennie!'],
            ['invalid-email', 'Az email címnek valós email címnek kell lennie!'],
            [str_repeat('a', 321) . '@example.com', 'Az email címnek valós email címnek kell lennie!']
        ];
    }
    public function testDuplicateEmail(): void {
        $this->setUpValidPostData();
        $this->mockUserModel
            ->expects($this->once())
            ->method('isEmailUniqueByEmail')
            ->with('test@example.com')
            ->willReturn(false);
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('Az email cím már foglalt!');

        $this->registrationHandler->processRegistration();
    }
    public function testInvalidBirthday(string $birthday, string $expectedErrorMessage): void {
        $this->setUpValidPostData();
        $_POST['birthday'] = $birthday;
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with($expectedErrorMessage);

        $this->registrationHandler->processRegistration();
    }
    public function invalidBirthdayProvider(): array {
        $futureDate = (new DateTime('now'))->modify('+1 day')->format('Y-m-d');
        $pastDate = (new DateTime('now'))->modify('-101 years')->format('Y-m-d');
        
        return [
            [$futureDate, 'A születési dátumnak nem lehet a jövőben vagy 100 évvel ezelőtt!'],
            [$pastDate, 'A születési dátumnak nem lehet a jövőben vagy 100 évvel ezelőtt!'],
            ['invalid-date', 'Érvénytelen dátumformátum!']
        ];
    }
    public function testInvalidGender(): void {
        $this->setUpValidPostData();
        $_POST['gender'] = 'invalid_gender';
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('A nem csak [férfi/nő] lehet!');

        $this->registrationHandler->processRegistration();
    }
    public function testInvalidPassword(string $password, string $passwordConfirmation, string $expectedErrorMessage): void {
        $this->setUpValidPostData();
        $_POST['password'] = $password;
        $_POST['passwordConfirmation'] = $passwordConfirmation;
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with($expectedErrorMessage);

        $this->registrationHandler->processRegistration();
    }
    public function invalidPasswordProvider(): array {
        return [
            ['short', 'short', 'A jelszónak legalább 8 karakter hosszúnak és maximum 255 karakter hosszúnak kell lennie!'],
            [str_repeat('a', 256), str_repeat('a', 256), 'A jelszónak legalább 8 karakter hosszúnak és maximum 255 karakter hosszúnak kell lennie!'],
            ['ValidPass123', 'DifferentPass456', 'A jelszavak nem egyeznek!']
        ];
    }
    public function testInvalidHeightWeight(string $height, string $weight, string $expectedErrorMessage): void {
        $this->setUpValidPostData();
        $_POST['height'] = $height;
        $_POST['weight'] = $weight;
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with($expectedErrorMessage);

        $this->registrationHandler->processRegistration();
    }
    public function invalidHeightWeightProvider(): array {
        return [
            ['39', '75', 'A magasságnak 40 és 250 között kell lennie!'],
            ['251', '75', 'A magasságnak 40 és 250 között kell lennie!'],
            ['180', '2', 'A súlynak 3 és 350 között kell lennie!'],
            ['180', '351', 'A súlynak 3 és 350 között kell lennie!']
        ];
    }
    public function testInvalidExerciseFrequency(): void {
        $this->setUpValidPostData();
        $_POST['exerciseFrequency'] = 'invalid_frequency';
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('Az edzés gyakorisága csak [kevés/ormál/magas] lehet!');

        $this->registrationHandler->processRegistration();
    }
    public function testInvalidGoal(): void {
        $this->setUpValidPostData();
        $_POST['goal'] = 'invalid_goal';
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with('A cél csak [fogyni/figyelni/hízni] lehet!');

        $this->registrationHandler->processRegistration();
    }
    public function testInvalidEnumFields(string $field, string $value, string $expectedErrorMessage): void {
        $this->setUpValidPostData();
        $_POST[$field] = $value;
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with($expectedErrorMessage);

        $this->registrationHandler->processRegistration();
    }
    public function invalidEnumProvider(): array {
        return [
            ['allergy', 'invalid_allergy', 'Az ételallergia csak [igen/nem] lehet!'],
            ['medAllergies', 'invalid_med_allergy', 'Az orvosságallergia csak [igen/nem/nem tudom] lehet!'],
            ['medications', 'invalid_medication', 'A gyógyszerek csak [igen/nem/ritkán] lehetnek!'],
            ['healthConditions', 'invalid_health_condition', 'Az egészségi állapot csak [igen/nem/korábban] lehet!'],
            ['chronicDisease', 'invalid_chronic_disease', 'A krónikus betegség csak [igen/nem] lehet!']
        ];
    }
    public function testInvalidTerms(bool $terms, bool $dataProtection, string $expectedErrorMessage): void {
        $this->setUpValidPostData();
        $_POST['terms'] = $terms ? 'on' : 'off';
        $_POST['data_protection'] = $dataProtection ? 'on' : 'off';
        $this->registrationHandler
            ->expects($this->once())
            ->method('showError')
            ->with($expectedErrorMessage);

        $this->registrationHandler->processRegistration();
    }
    public function invalidTermsProvider(): array {
        return [
            [false, true, 'Kérjük fogadja el a szolgáltatásokat!'],
            [true, false, 'Kérjük fogadja el az adatvédelmi irányelveket!']
        ];
    }
}