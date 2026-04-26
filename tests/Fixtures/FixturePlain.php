<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures;

/**
 * Entity that does not implement any of the bundle's contracts — used to verify
 * filters/listeners skip unmarked entities.
 */
final class FixturePlain {}
