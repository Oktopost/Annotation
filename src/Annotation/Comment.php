<?php
namespace Annotation;


class Comment
{
	/**
	 * @param mixed $source
	 * @return \ReflectionMethod|null
	 */
	private static function findMethod($source): ?\ReflectionMethod
	{
		if (is_string($source))
		{
			$source = explode('::', $source, 2);
		}
		
		if (!is_array($source) || count($source) != 2 || !isset($source[0], $source[1]))
			return null;
		
		[$target, $name] = $source;
		
		if (!is_string($name) || (!is_object($target) && !is_string($target)))
			return null;
		
		// Don't check with is_callable(): since PHP 8.0 it returns false for a non-static method given by class name.
		try
		{
			return new \ReflectionMethod($target, $name);
		}
		catch (\ReflectionException $e)
		{
			return null;
		}
	}
	
	
	/**
	 * @param mixed $source
	 * @return string
	 */
	public static function get($source): string
	{
		if ($source instanceof \Reflector)
		{
			if (!method_exists($source, 'getDocComment'))
			{
				throw new \Exception('Unexpected object type');
			}
			
			return $source->getDocComment();
		}
		else if ($source instanceof \Closure || (is_string($source) && function_exists($source)))
		{
			return self::get(new \ReflectionFunction($source));
		}
		
		$method = self::findMethod($source);
		
		if ($method)
		{
			return self::get($method);
		}
		else if (is_object($source))
		{
			return self::get(new \ReflectionClass($source));
		}
		else if (is_string($source) && (class_exists($source) || interface_exists($source)))
		{
			return self::get(new \ReflectionClass($source));
		}
		
		throw new \Exception('Unexpected object type');
	}
}