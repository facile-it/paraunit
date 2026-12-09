<?php

declare(strict_types=1);

namespace Paraunit\Configuration;

class PassThrough
{
    private const array DISALLOWED_OPTIONS = [
        '--no-configuration',
        '--extension',
        '--no-extensions',
        '--no-logging',
        '--coverage-php',
        '--teamcity',
        '--testdox',
        '--atleast-version',
        '--check-version',
        '--generate-configuration',
        '--generate-baseline',
        '--migrate-configuration',
        '--list-suites',
        '--list-groups',
        '--list-tests',
        '--list-tests-xml',
        '--check-php-configuration',
        '--all',
        '--display-incomplete',
        '--display-skipped',
        '--display-errors',
        '--validate-configuration',
        '--list-test-ids',
        '--json',
        '--log-json',
        '--details-limit',
        '--show-effective-configuration',
    ];

    /** @var list<string> */
    public readonly array $options;

    /**
     * @param string[]|null $options
     */
    public function __construct(?array $options = [])
    {
        foreach ($options ?? [] as $option) {
            if (in_array($option, self::DISALLOWED_OPTIONS, true)) {
                throw new \InvalidArgumentException('Invalid passed-through option: ' . $option);
            }
        }

        $this->options = array_values($options ?? []);
    }
}
