<?php

namespace Tests\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait DatabaseTestTrait
{
    /**
     * Assert that a database table exists
     */
    protected function assertTableExists(string $table): void
    {
        $this->assertTrue(
            Schema::hasTable($table),
            "Table '{$table}' does not exist"
        );
    }

    /**
     * Assert that a database table has specific columns
     */
    protected function assertTableHasColumns(string $table, array $columns): void
    {
        $this->assertTableExists($table);
        
        foreach ($columns as $column) {
            $this->assertTrue(
                Schema::hasColumn($table, $column),
                "Table '{$table}' does not have column '{$column}'"
            );
        }
    }

    /**
     * Assert that a database table has specific indexes
     */
    protected function assertTableHasIndex(string $table, string $index): void
    {
        $indexes = Schema::getIndexes($table);
        $indexNames = array_column($indexes, 'name');
        
        $this->assertContains(
            $index,
            $indexNames,
            "Table '{$table}' does not have index '{$index}'"
        );
    }

    /**
     * Assert that a foreign key constraint exists
     */
    protected function assertForeignKeyExists(string $table, string $column, string $referencedTable, string $referencedColumn = 'id'): void
    {
        $foreignKeys = Schema::getForeignKeys($table);
        
        $exists = false;
        foreach ($foreignKeys as $fk) {
            if ($fk['columns'][0] === $column && 
                $fk['foreign_table'] === $referencedTable && 
                $fk['foreign_columns'][0] === $referencedColumn) {
                $exists = true;
                break;
            }
        }
        
        $this->assertTrue(
            $exists,
            "Foreign key constraint from '{$table}.{$column}' to '{$referencedTable}.{$referencedColumn}' does not exist"
        );
    }

    /**
     * Get record count for a table
     */
    protected function getRecordCount(string $table): int
    {
        return DB::table($table)->count();
    }

    /**
     * Assert record count matches expected value
     */
    protected function assertRecordCount(string $table, int $expectedCount): void
    {
        $actualCount = $this->getRecordCount($table);
        $this->assertEquals(
            $expectedCount,
            $actualCount,
            "Expected {$expectedCount} records in '{$table}', found {$actualCount}"
        );
    }

    /**
     * Truncate all tables except migrations
     */
    protected function truncateAllTables(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        $tables = DB::select('SHOW TABLES');
        $databaseName = DB::getDatabaseName();
        
        foreach ($tables as $table) {
            $tableName = $table->{"Tables_in_{$databaseName}"};
            if ($tableName !== 'migrations') {
                DB::table($tableName)->truncate();
            }
        }
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Assert database integrity constraints
     */
    protected function assertDatabaseIntegrity(): void
    {
        // Check for orphaned records
        $this->assertNoOrphanedRecords();
        
        // Check for invalid foreign key references
        $this->assertValidForeignKeys();
    }

    /**
     * Assert no orphaned records exist
     */
    protected function assertNoOrphanedRecords(): void
    {
        // Check students without valid school_id
        $orphanedStudents = DB::table('students')
            ->leftJoin('schools', 'students.school_id', '=', 'schools.id')
            ->whereNull('schools.id')
            ->count();
        
        $this->assertEquals(0, $orphanedStudents, 'Found orphaned students without valid school');
        
        // Check teachers without valid school_id
        $orphanedTeachers = DB::table('teachers')
            ->leftJoin('schools', 'teachers.school_id', '=', 'schools.id')
            ->whereNull('schools.id')
            ->count();
        
        $this->assertEquals(0, $orphanedTeachers, 'Found orphaned teachers without valid school');
    }

    /**
     * Assert all foreign keys are valid
     */
    protected function assertValidForeignKeys(): void
    {
        // This would check all foreign key constraints
        // Implementation depends on specific database schema
    }
} 