<?php declare(strict_types = 1);

namespace Dag\Generator\Impl;

use Throwable;

final class ExceptionGenerator implements IGenerator
{

	/**
	 * @param Throwable $input
	 * @return mixed[]
	 */
	public function generate(mixed $input): array
	{
		return [
			'error' => $input->getMessage(),
		];
	}

}
