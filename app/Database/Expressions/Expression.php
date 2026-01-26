<?php

namespace App\Database\Expressions;

use App\Database\Expressions\Grammar\GrammarInterface;
use App\Database\Expressions\Grammar\MySqlGrammar;
use App\Database\Expressions\Grammar\PostgresGrammar;
use Illuminate\Contracts\Database\Query\Expression as ExpressionContract;
use Illuminate\Database\Grammar;
use Illuminate\Database\Query\Grammars\MySqlGrammar as LaravelMySqlGrammar;
use Illuminate\Database\Query\Grammars\PostgresGrammar as LaravelPostgresGrammar;
use Illuminate\Database\Query\Grammars\SQLiteGrammar as LaravelSQLiteGrammar;

abstract class Expression implements ExpressionContract
{
    protected ?string $alias = null;

    /**
     * Get the value of the expression (called by Laravel's query builder).
     */
    public function getValue(Grammar $grammar): string
    {
        $sql = $this->toSql($this->resolveGrammar($grammar));

        if ($this->alias !== null) {
            return "{$sql} AS {$this->alias}";
        }

        return $sql;
    }

    /**
     * Set an alias for this expression.
     */
    public function as(string $alias): static
    {
        $this->alias = $alias;

        return $this;
    }

    /**
     * Get the raw SQL string (for use in whereRaw, etc.).
     */
    public function toRaw(?string $driver = null): string
    {
        $grammar = $this->getGrammarForDriver($driver ?? config('database.default'));

        return $this->toSql($grammar);
    }

    /**
     * Convert to string (uses default connection).
     */
    public function __toString(): string
    {
        return $this->toRaw();
    }

    /**
     * Generate the SQL for this expression.
     */
    abstract protected function toSql(GrammarInterface $grammar): string;

    /**
     * Resolve the appropriate grammar from Laravel's grammar.
     */
    protected function resolveGrammar(Grammar $grammar): GrammarInterface
    {
        return match (true) {
            $grammar instanceof LaravelPostgresGrammar => new PostgresGrammar(),
            $grammar instanceof LaravelMySqlGrammar => new MySqlGrammar(),
            $grammar instanceof LaravelSQLiteGrammar => new MySqlGrammar(), // SQLite is MySQL-like
            default => new MySqlGrammar(),
        };
    }

    /**
     * Get grammar for a specific driver.
     */
    protected function getGrammarForDriver(string $connection): GrammarInterface
    {
        $driver = config("database.connections.{$connection}.driver", 'mysql');

        return match ($driver) {
            'pgsql' => new PostgresGrammar(),
            default => new MySqlGrammar(),
        };
    }

    /**
     * Resolve a value that could be an Expression or a string.
     */
    protected function resolveValue(mixed $value, GrammarInterface $grammar): string
    {
        if ($value instanceof Expression) {
            return $value->toSql($grammar);
        }

        return (string) $value;
    }
}
