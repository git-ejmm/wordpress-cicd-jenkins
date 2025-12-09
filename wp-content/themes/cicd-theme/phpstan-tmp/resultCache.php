<?php declare(strict_types = 1);

return [
	'lastFullAnalysisTime' => 1765232621,
	'meta' => array (
  'cacheVersion' => 'v12-linesToIgnore',
  'phpstanVersion' => '2.1.33',
  'metaExtensions' => 
  array (
  ),
  'phpVersion' => 80102,
  'projectConfig' => '{parameters: {level: 5, paths: [/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme], tmpDir: /home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-tmp, excludePaths: {analyseAndScan: [vendor, phpstan-tmp], analyse: []}}}',
  'analysedPaths' => 
  array (
    0 => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme',
  ),
  'scannedFiles' => 
  array (
  ),
  'composerLocks' => 
  array (
    '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/composer.lock' => '8d351356370e3ac42a45147f4f05a9f92d182875',
  ),
  'composerInstalled' => 
  array (
    '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/vendor/composer/installed.php' => 
    array (
      'versions' => 
      array (
        'phpstan/phpstan' => 
        array (
          'pretty_version' => '2.1.33',
          'version' => '2.1.33.0',
          'type' => 'library',
          'install_path' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/vendor/composer/../phpstan/phpstan',
          'aliases' => 
          array (
          ),
          'reference' => '9e800e6bee7d5bd02784d4c6069b48032d16224f',
          'dev_requirement' => true,
        ),
      ),
    ),
  ),
  'executedFilesHashes' => 
  array (
    'phar:///home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/Attribute85.php' => '123dcd45f03f2463904087a66bfe2bc139760df0',
    'phar:///home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionAttribute.php' => '0b4b78277eb6545955d2ce5e09bff28f1f8052c8',
    'phar:///home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionIntersectionType.php' => 'a3e6299b87ee5d407dae7651758edfa11a74cb11',
    'phar:///home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionUnionType.php' => '1b349aa997a834faeafe05fa21bc31cae22bf2e2',
  ),
  'phpExtensions' => 
  array (
    0 => 'Core',
    1 => 'FFI',
    2 => 'PDO',
    3 => 'Phar',
    4 => 'Reflection',
    5 => 'SPL',
    6 => 'Zend OPcache',
    7 => 'calendar',
    8 => 'ctype',
    9 => 'date',
    10 => 'exif',
    11 => 'fileinfo',
    12 => 'filter',
    13 => 'ftp',
    14 => 'gettext',
    15 => 'hash',
    16 => 'iconv',
    17 => 'intl',
    18 => 'json',
    19 => 'libxml',
    20 => 'mbstring',
    21 => 'openssl',
    22 => 'pcntl',
    23 => 'pcre',
    24 => 'posix',
    25 => 'readline',
    26 => 'session',
    27 => 'shmop',
    28 => 'sockets',
    29 => 'sodium',
    30 => 'standard',
    31 => 'sysvmsg',
    32 => 'sysvsem',
    33 => 'sysvshm',
    34 => 'tokenizer',
    35 => 'zlib',
  ),
  'stubFiles' => 
  array (
  ),
  'level' => '5',
),
	'projectExtensionFiles' => array (
),
	'errorsCallback' => static function (): array { return array (
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/index.php' => 
  array (
    0 => 
    PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Function get_header not found.',
       'file' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/index.php',
       'line' => 3,
       'canBeIgnored' => true,
       'filePath' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/index.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more at https://phpstan.org/user-guide/discovering-symbols',
       'nodeLine' => 3,
       'nodeType' => 'PhpParser\\Node\\Expr\\FuncCall',
       'identifier' => 'function.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Function get_footer not found.',
       'file' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/index.php',
       'line' => 8,
       'canBeIgnored' => true,
       'filePath' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/index.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more at https://phpstan.org/user-guide/discovering-symbols',
       'nodeLine' => 8,
       'nodeType' => 'PhpParser\\Node\\Expr\\FuncCall',
       'identifier' => 'function.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php' => 
  array (
    0 => 
    PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Variable $a might not be defined.',
       'file' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php',
       'line' => 6,
       'canBeIgnored' => true,
       'filePath' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 6,
       'nodeType' => 'PhpParser\\Node\\Expr\\Variable',
       'identifier' => 'variable.undefined',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    1 => 
    PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Binary operation "+" between int and \'texto\' results in an error.',
       'file' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php',
       'line' => 10,
       'canBeIgnored' => true,
       'filePath' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 10,
       'nodeType' => 'PhpParser\\Node\\Expr\\BinaryOp\\Plus',
       'identifier' => 'binaryOp.invalid',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    2 => 
    PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Offset \'no_existe\' does not exist on array{}.',
       'file' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php',
       'line' => 15,
       'canBeIgnored' => true,
       'filePath' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php',
       'traitFilePath' => NULL,
       'tip' => NULL,
       'nodeLine' => 15,
       'nodeType' => 'PhpParser\\Node\\Expr\\ArrayDimFetch',
       'identifier' => 'offsetAccess.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
    3 => 
    PHPStan\Analyser\Error::__set_state(array(
       'message' => 'Function do_something_undefined not found.',
       'file' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php',
       'line' => 18,
       'canBeIgnored' => true,
       'filePath' => '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php',
       'traitFilePath' => NULL,
       'tip' => 'Learn more at https://phpstan.org/user-guide/discovering-symbols',
       'nodeLine' => 18,
       'nodeType' => 'PhpParser\\Node\\Expr\\FuncCall',
       'identifier' => 'function.notFound',
       'metadata' => 
      array (
      ),
       'fixedErrorDiff' => NULL,
    )),
  ),
); },
	'locallyIgnoredErrorsCallback' => static function (): array { return array (
); },
	'linesToIgnore' => array (
),
	'unmatchedLineIgnores' => array (
),
	'collectedDataCallback' => static function (): array { return array (
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/bad-debug.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\FunctionWithoutImpurePointsCollector' => 
    array (
      0 => 'addNumbers',
    ),
  ),
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\FunctionWithoutImpurePointsCollector' => 
    array (
      0 => 'sumBad',
    ),
  ),
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/search-ssti-debug.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureFuncCallCollector' => 
    array (
      0 => 
      array (
        0 => 'http_response_code',
        1 => 10,
      ),
    ),
  ),
); },
	'dependencies' => array (
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/bad-debug.php' => 
  array (
    'fileHash' => '426e970deb2e5aef8c3d78fe71ca82281c23db68',
    'dependentFiles' => 
    array (
    ),
  ),
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/index.php' => 
  array (
    'fileHash' => '1b1073e99e1f27254f9edb7514f576d36d704d5a',
    'dependentFiles' => 
    array (
    ),
  ),
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php' => 
  array (
    'fileHash' => '5e39f0533bb990230d8e0ff9c65b24dce78a721d',
    'dependentFiles' => 
    array (
    ),
  ),
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/search-debug.php' => 
  array (
    'fileHash' => '5661fd9a5c645bb7211f72d4a8354854ad4391d6',
    'dependentFiles' => 
    array (
    ),
  ),
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/search-ssti-debug.php' => 
  array (
    'fileHash' => '6a46bc40da8b82d943328206da62a4170697152a',
    'dependentFiles' => 
    array (
    ),
  ),
),
	'exportedNodesCallback' => static function (): array { return array (
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/bad-debug.php' => 
  array (
    0 => 
    PHPStan\Dependency\ExportedNode\ExportedFunctionNode::__set_state(array(
       'name' => 'addNumbers',
       'phpDoc' => NULL,
       'byRef' => false,
       'returnType' => NULL,
       'parameters' => 
      array (
        0 => 
        PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
           'name' => 'a',
           'type' => NULL,
           'byRef' => false,
           'variadic' => false,
           'hasDefault' => false,
           'attributes' => 
          array (
          ),
        )),
        1 => 
        PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
           'name' => 'b',
           'type' => NULL,
           'byRef' => false,
           'variadic' => false,
           'hasDefault' => false,
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/home/ubuntu/wordpress-cicd-jenkins/wp-content/themes/cicd-theme/phpstan-demo-bad.php' => 
  array (
    0 => 
    PHPStan\Dependency\ExportedNode\ExportedFunctionNode::__set_state(array(
       'name' => 'sumBad',
       'phpDoc' => NULL,
       'byRef' => false,
       'returnType' => 'int',
       'parameters' => 
      array (
        0 => 
        PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
           'name' => 'a',
           'type' => 'int',
           'byRef' => false,
           'variadic' => false,
           'hasDefault' => false,
           'attributes' => 
          array (
          ),
        )),
        1 => 
        PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
           'name' => 'b',
           'type' => 'int',
           'byRef' => false,
           'variadic' => false,
           'hasDefault' => false,
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
); },
];
