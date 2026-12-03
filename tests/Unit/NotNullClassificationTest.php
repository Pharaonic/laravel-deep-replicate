<?php

declare(strict_types=1);

use Illuminate\Database\QueryException;
use Pharaonic\Laravel\DeepReplicate\Engine\ReplicationEngine;

/*
 * The NOT NULL check behind UnresolvableForeignKeyCycleException reads the
 * driver error only; the bindings Laravel appends to the message are ignored.
 */

/**
 * @param  array{0: string, 1: int, 2: string}  $errorInfo
 * @param  list<string>  $bindings
 */
function deepReplicateQueryException(array $errorInfo, array $bindings = []): QueryException
{
    $previous = new PDOException('SQLSTATE['.$errorInfo[0].']: Integrity constraint violation: '.$errorInfo[1].' '.$errorInfo[2]);
    $previous->errorInfo = $errorInfo;

    return new QueryException('testing', 'insert into users (email, team_id) values (?, ?)', $bindings ?: ['a@example.test', null], $previous);
}

function deepReplicateRejectsNull(QueryException $exception): bool
{
    $method = new ReflectionMethod(ReplicationEngine::class, 'rejectsNull');
    $method->setAccessible(true);

    return (bool) $method->invoke(new ReplicationEngine, $exception, ['team_id']);
}

test('it reads the driver error', function (array $errorInfo, bool $expected) {
    expect(deepReplicateRejectsNull(deepReplicateQueryException($errorInfo)))->toBe($expected);
})->with([
    'pgsql' => [['23502', 7, "ERROR:  null value in column \"team_id\" of relation \"users\" violates not-null constraint\nDETAIL:  Failing row contains (1, null)."], true],
    'pgsql before 13' => [['23502', 7, 'ERROR:  null value in column "team_id" violates not-null constraint'], true],
    'pgsql other column' => [['23502', 7, 'ERROR:  null value in column "name" of relation "users" violates not-null constraint'], false],
    'pgsql detail naming the column' => [['23502', 7, "ERROR:  null value in column \"name\" violates not-null constraint\nDETAIL:  null value in column \"team_id\""], false],
    'mysql' => [['23000', 1048, "Column 'team_id' cannot be null"], true],
    'mysql other column' => [['23000', 1048, "Column 'name' cannot be null"], false],
    'mysql unique' => [['23000', 1062, "Duplicate entry 'Column 'team_id' cannot be null' for key 'users_email_unique'"], false],
    'sqlite' => [['23000', 19, 'NOT NULL constraint failed: users.team_id'], true],
    'sqlite extended code' => [['23000', 1299, 'NOT NULL constraint failed: users.team_id'], true],
    'sqlite unique' => [['23000', 19, 'UNIQUE constraint failed: users.email'], false],
    'sqlite similar column' => [['23000', 19, 'NOT NULL constraint failed: users.team_id_old'], false],
    'sqlsrv' => [['23000', 515, "[Microsoft][ODBC Driver 18 for SQL Server][SQL Server]Cannot insert the value NULL into column 'team_id', table 'app.dbo.users'; column does not allow nulls. INSERT fails."], true],
    'sqlsrv unique' => [['23000', 2627, "Violation of UNIQUE KEY constraint 'users_email_unique'. Cannot insert the value NULL into column 'team_id',"], false],
    'other state' => [['42S22', 1054, "Unknown column 'team_id'"], false],
]);

test('bindings imitating the driver text are ignored', function () {
    // A unique violation whose bindings carry every driver's NOT NULL text.
    $exception = deepReplicateQueryException(['23000', 19, 'UNIQUE constraint failed: users.email'], [
        "NOT NULL constraint failed: users.team_id Column 'team_id' cannot be null",
        'null value in column "team_id"',
    ]);

    expect($exception->getMessage())->toContain("Column 'team_id' cannot be null");
    expect(deepReplicateRejectsNull($exception))->toBeFalse();
});
