<?php declare(strict_types = 1);

namespace Tests\Cases;

use Contributte\Tester\Toolkit;
use Dag\Generator\Generator;
use Dag\Generator\Impl\ExceptionGenerator;
use Dag\Generator\Impl\FallbackGenerator;
use Dag\Generator\Impl\IGenerator;
use RuntimeException;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';

Toolkit::test(function (): void {
	$generator = new FallbackGenerator();
	$result = $generator->generate(null);
	Assert::same(['error' => 'Endpoint not found'], $result);
});

Toolkit::test(function (): void {
	$generator = new ExceptionGenerator();
	$result = $generator->generate(new RuntimeException('Test error'));
	Assert::same(['error' => 'Test error'], $result);
});

Toolkit::test(function (): void {
	$generator = new Generator();
	$fallback = new FallbackGenerator();
	$generator->add(IGenerator::FALLBACK, $fallback);

	$result = $generator->generate(IGenerator::FALLBACK, null);
	Assert::same(['error' => 'Endpoint not found'], $result);
});
