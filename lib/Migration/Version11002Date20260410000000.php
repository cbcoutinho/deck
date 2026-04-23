<?php

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

declare(strict_types=1);
namespace OCA\Deck\Migration;

use Closure;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

class Version11002Date20260410000000 extends SimpleMigrationStep {
	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options) {
		$schema = $schemaClosure();

		if ($schema->hasTable('deck_cards')) {
			$table = $schema->getTable('deck_cards');
			if (!$table->hasColumn('dependent_cards')) {
				$table->addColumn('dependent_cards', 'text', [
					'notnull' => false,
				]);
			}
		}
		return $schema;
	}
}
