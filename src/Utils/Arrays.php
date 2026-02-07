<?php declare(strict_types = 1);

namespace Dag\Utils;

use Contributte\Utils\Arrays as CArrays;

class Arrays extends CArrays
{

	/**
	 * @return mixed[]
	 */
	public static function toArray(mixed $data): array
	{
		return json_decode(json_encode($data), true);
	}

}
