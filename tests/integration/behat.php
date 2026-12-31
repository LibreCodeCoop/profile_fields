<?php

/**
 * SPDX-FileCopyrightText: 2026 LibreCode coop and LibreCode contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

declare(strict_types=1);

use Behat\Config\Config;
use Behat\Config\Extension;
use Behat\Config\Formatter\JUnitFormatter;
use Behat\Config\Formatter\PrettyFormatter;
use Behat\Config\Profile;
use Behat\Config\Suite;
use LibreSign\Behat\MailpitExtension\Context\MailpitContext;
use LibreSign\Behat\MailpitExtension\ServiceContainer\MailpitExtension;
use PhpBuiltin\Server;

return (new Config())
	->withProfile((new Profile('default', [
		'autoload' => [
			'' => '%paths.base%/features/bootstrap',
		],
	]))
		->withSuite((new Suite('default'))
			->withContexts(MockWebServerContext::class, MailpitContext::class)
			->withPaths('%paths.base%/features'))
		->withExtension(new Extension(MailpitExtension::class, [
			'base_url' => 'http://mailpit:8025',
		]))
		->withExtension(new Extension(Server::class, [
			'workers' => 10,
		]))
		->withFormatter(new PrettyFormatter())
		->withFormatter((new JUnitFormatter())->withOutputPath('%paths.base%/output')));
