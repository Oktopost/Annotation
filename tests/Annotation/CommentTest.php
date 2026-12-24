<?php
namespace Annotation;


use PHPUnit\Framework\Attributes\DataProvider;


class CommentTest extends \PHPUnit\Framework\TestCase 
{
	const FUNC_COMMENT = '/** Hello world */';
	const CLASS_COMMENT = '/** Comment on class a */';
	const METHOD_COMMENT = '/** Comment on method a */';
	const STATIC_METHOD_COMMENT = '/** Comment on static method b */';
	const PROPERTY_COMMENT = '/** @var Comment on property */';
	const INTERFACE_COMMENT = '/** Comment on interface a */';
	const PRIVATE_METHOD_COMMENT = '/** Comment on private method d */';
	const INVOKABLE_CLASS_COMMENT = '/** Comment on invokable class */';
	
	
	public function test_get_ByFunctionName()
	{
		self::assertEquals(self::FUNC_COMMENT, Comment::get('\Annotation\CommentTest_Func'));
	}
	
	public function test_get_ByFunctionReflection()
	{
		self::assertEquals(self::FUNC_COMMENT, Comment::get(new \ReflectionFunction('\Annotation\CommentTest_Func')));
	}
	
	
	public function test_get_ByClassName()
	{
		self::assertEquals(self::CLASS_COMMENT, Comment::get('\Annotation\CommentTest_HelpClass'));
	}
	
	public function test_get_ByClassReflection()
	{
		self::assertEquals(self::CLASS_COMMENT, Comment::get(new \ReflectionClass('\Annotation\CommentTest_HelpClass')));
	}
	
	public function test_get_ByClassInstance()
	{
		self::assertEquals(self::CLASS_COMMENT, Comment::get(new \Annotation\CommentTest_HelpClass));
	}
	
	
	public function test_get_ByMethodName()
	{
		self::assertEquals(self::METHOD_COMMENT, Comment::get('\Annotation\CommentTest_HelpClass::a'));
	}
	
	public function test_get_ByMethodReflection()
	{
		self::assertEquals(self::METHOD_COMMENT, Comment::get(new \ReflectionMethod('\Annotation\CommentTest_HelpClass', 'a')));
	}
	
	public function test_get_ByCallableArray()
	{
		self::assertEquals(self::METHOD_COMMENT, Comment::get([new \Annotation\CommentTest_HelpClass, 'a']));
	}
	
	
	public function test_get_ByStaticMethodName()
	{
		self::assertEquals(self::STATIC_METHOD_COMMENT, Comment::get('\Annotation\CommentTest_HelpClass::b'));
	}
	
	public function test_get_ByStaticMethodReflection()
	{
		self::assertEquals(self::STATIC_METHOD_COMMENT, Comment::get(new \ReflectionMethod('\Annotation\CommentTest_HelpClass', 'b')));
	}
	
	public function test_get_ByStaticMethodInArrayWithInstance()
	{
		self::assertEquals(self::STATIC_METHOD_COMMENT, Comment::get([new \Annotation\CommentTest_HelpClass, 'b']));
	}
	
	public function test_get_ByStaticMethodInArray()
	{
		self::assertEquals(self::STATIC_METHOD_COMMENT, Comment::get(['\Annotation\CommentTest_HelpClass', 'b']));
	}
	
	
	public function test_get_ByPropertyReflection()
	{
		self::assertEquals(self::PROPERTY_COMMENT, Comment::get(new \ReflectionProperty('\Annotation\CommentTest_HelpClass', 'c')));
	}
	
	public function test_get_ByInterfaceName()
	{
		self::assertEquals(self::INTERFACE_COMMENT, Comment::get(CommentTest_HelpInterface::class));
	}
	
	public function test_get_ByMethodInArray()
	{
		self::assertEquals(self::METHOD_COMMENT, Comment::get([CommentTest_HelpClass::class, 'a']));
	}
	
	public function test_get_ByInheritedMethod()
	{
		self::assertEquals(self::METHOD_COMMENT, Comment::get([CommentTest_HelpChildClass::class, 'a']));
		self::assertEquals(self::METHOD_COMMENT, Comment::get(CommentTest_HelpChildClass::class . '::a'));
	}
	
	public function test_get_ByPrivateMethod()
	{
		self::assertEquals(self::PRIVATE_METHOD_COMMENT, Comment::get([CommentTest_HelpClass::class, 'd']));
		self::assertEquals(self::PRIVATE_METHOD_COMMENT, Comment::get(CommentTest_HelpClass::class . '::d'));
		self::assertEquals(self::PRIVATE_METHOD_COMMENT, Comment::get([new CommentTest_HelpClass, 'd']));
	}
	
	public function test_get_ByInheritedPrivateMethod()
	{
		self::assertEquals(self::PRIVATE_METHOD_COMMENT, Comment::get([new CommentTest_HelpChildClass, 'd']));
		self::assertEquals(self::PRIVATE_METHOD_COMMENT, Comment::get([CommentTest_HelpChildClass::class, 'd']));
		self::assertEquals(self::PRIVATE_METHOD_COMMENT, Comment::get(CommentTest_HelpChildClass::class . '::d'));
	}
	
	public function test_get_MethodWithoutComment_ReturnEmptyString()
	{
		self::assertSame('', Comment::get([new CommentTest_HelpClass, 'e']));
		self::assertSame('', Comment::get([CommentTest_HelpClass::class, 'e']));
	}
	
	
	public function test_get_ByClosure()
	{
		$closure = /** Comment on closure */ function () {};
		
		self::assertEquals('/** Comment on closure */', Comment::get($closure));
	}
	
	public function test_get_ByInvokableObject_ReturnClassComment()
	{
		self::assertEquals(self::INVOKABLE_CLASS_COMMENT, Comment::get(new CommentTest_HelpInvokableClass));
	}
	
	
	public static function invalidSourceProvider(): array
	{
		return [
			'unknown name'				=> ['a'],
			'empty string'				=> [''],
			'unknown class in string'	=> ['CommentTest_Unknown::a'],
			'unknown method in string'	=> [CommentTest_HelpClass::class . '::unknown'],
			'missing method in string'	=> [CommentTest_HelpClass::class . '::'],
			'missing class in string'	=> ['::a'],
			'unknown class in array'	=> [['CommentTest_Unknown', 'a']],
			'unknown method in array'	=> [[CommentTest_HelpClass::class, 'unknown']],
			'unknown method of object'	=> [[new CommentTest_HelpClass, 'unknown']],
			'empty array'				=> [[]],
			'array without method'		=> [[CommentTest_HelpClass::class]],
			'array with extra item'		=> [[CommentTest_HelpClass::class, 'a', 'b']],
			'array with string keys'	=> [['class' => CommentTest_HelpClass::class, 'method' => 'a']],
			'array with invalid class'	=> [[1, 'a']],
			'array with array as class'	=> [[[], 'a']],
			'array with invalid method'	=> [[CommentTest_HelpClass::class, []]],
			'null'						=> [null],
			'integer'					=> [5],
			'reflector without comment'	=> [new \ReflectionParameter('strlen', 0)]
		];
	}
	
	#[DataProvider('invalidSourceProvider')]
	public function test_get_InvalidSource_ErrorThrown($source)
	{
		$this->expectException(\Exception::class);
		$this->expectExceptionMessageIsOrContains('Unexpected object type');
		
		Comment::get($source);
	}
}

{
	/** Hello world */
	function CommentTest_Func()
	{
		
	}
	
	
	/** Comment on class a */
	class CommentTest_HelpClass
	{
		/** @var Comment on property */
		public $c;
		
		/** Comment on method a */
		public function a() {}
		
		/** Comment on static method b */
		public static function b() {}
		
		/** Comment on private method d */
		private function d() {}
		
		public function e() {}
	}
	
	class CommentTest_HelpChildClass extends CommentTest_HelpClass
	{
		
	}
	
	/** Comment on invokable class */
	class CommentTest_HelpInvokableClass
	{
		/** Comment on invoke */
		public function __invoke() {}
	}
	
	/** Comment on interface a */
	interface CommentTest_HelpInterface
	{
		
	}
}