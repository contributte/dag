<?php declare(strict_types = 1);

namespace Dag\Utils;

class Zeit
{

	public static function now(): bool
	{
		return (bool) getenv('NOW_REGION');
	}

}
