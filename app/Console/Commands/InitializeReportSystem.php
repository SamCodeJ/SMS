<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Database\Seeders\ReportSystemSeeder;
use Illuminate\Support\Facades\DB;

class InitializeReportSystem extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'reports:init {--force : Force re-initialization even if data exists}';

    /**
     * The console command description.
     */
    protected $description = 'Initialize the report system with default templates and data sources';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Initializing Report Generation System...');

        // Check if system is already initialized
        if (!$this->option('force') && $this->isAlreadyInitialized()) {
            $this->warn('Report system is already initialized. Use --force to re-initialize.');
            return Command::SUCCESS;
        }

        try {
            DB::beginTransaction();

            if ($this->option('force')) {
                $this->info('🗑️  Cleaning existing data...');
                $this->cleanExistingData();
            }

            $this->info('📊 Creating data sources...');
            $this->createDataSources();

            $this->info('📋 Creating report templates...');
            $this->createReportTemplates();

            $this->info('✅ Running report system seeder...');
            $seeder = new ReportSystemSeeder();
            $seeder->run();

            DB::commit();

            $this->newLine();
            $this->info('🎉 Report system initialized successfully!');
            $this->newLine();
            
            $this->displaySummary();

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Failed to initialize report system: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * Check if the report system is already initialized.
     */
    private function isAlreadyInitialized(): bool
    {
        return DB::table('data_sources')->exists() || DB::table('report_templates')->exists();
    }

    /**
     * Clean existing data.
     */
    private function cleanExistingData(): void
    {
        DB::table('report_audit_logs')->delete();
        DB::table('report_bookmarks')->delete();
        DB::table('report_comments')->delete();
        DB::table('report_shares')->delete();
        DB::table('report_executions')->delete();
        DB::table('report_schedules')->delete();
        DB::table('custom_reports')->delete();
        DB::table('report_templates')->delete();
        DB::table('data_sources')->delete();
    }

    /**
     * Create data sources by introspecting existing tables.
     */
    private function createDataSources(): void
    {
        $this->withProgressBar([
            'students', 'teachers', 'grades', 'fee_payments', 'attendance'
        ], function ($table) {
            $this->createDataSourceForTable($table);
        });
        $this->newLine();
    }

    /**
     * Create a data source for a specific table.
     */
    private function createDataSourceForTable(string $table): void
    {
        if (!DB::getSchemaBuilder()->hasTable($table)) {
            $this->warn("  ⚠️  Table '$table' does not exist. Skipping...");
            return;
        }

        $columns = DB::getSchemaBuilder()->getColumnListing($table);
        $fields = [];

        foreach ($columns as $column) {
            $type = DB::getSchemaBuilder()->getColumnType($table, $column);
            $fields[$column] = [
                'label' => ucwords(str_replace('_', ' ', $column)),
                'type' => $type,
                'sortable' => true,
                'filterable' => true,
                'searchable' => in_array($type, ['string', 'text']),
                'format' => $this->getDefaultFormat($type),
            ];
        }

        DB::table('data_sources')->insert([
            'name' => ucwords(str_replace('_', ' ', $table)),
            'description' => "Data from the $table table",
            'type' => 'table',
            'source_identifier' => $table,
            'fields_config' => json_encode(['fields' => $fields]),
            'relationships' => json_encode([]),
            'permissions' => json_encode(['roles' => ['super_admin', 'admin']]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get default format for a field type.
     */
    private function getDefaultFormat(string $type): ?string
    {
        return match($type) {
            'date' => 'date',
            'datetime', 'timestamp' => 'datetime',
            'time' => 'time',
            'decimal', 'float', 'double' => 'number',
            'boolean' => 'boolean',
            default => null,
        };
    }

    /**
     * Create default report templates.
     */
    private function createReportTemplates(): void
    {
        $templates = [
            'Student List Report',
            'Academic Performance Report',
            'Fee Collection Report',
            'Attendance Summary Report',
            'Teacher Performance Report'
        ];

        $this->withProgressBar($templates, function ($template) {
            // Templates will be created by the seeder
            usleep(100000); // Small delay for visual effect
        });
        $this->newLine();
    }

    /**
     * Display initialization summary.
     */
    private function displaySummary(): void
    {
        $dataSourcesCount = DB::table('data_sources')->count();
        $templatesCount = DB::table('report_templates')->count();

        $this->table(
            ['Component', 'Count', 'Status'],
            [
                ['Data Sources', $dataSourcesCount, '✅ Ready'],
                ['Report Templates', $templatesCount, '✅ Ready'],
                ['System Status', 'Initialized', '✅ Ready'],
            ]
        );

        $this->newLine();
        $this->info('🔗 Access the report builder at: /reports');
        $this->info('📚 Available templates:');
        
        $templates = DB::table('report_templates')
            ->select('name', 'category')
            ->orderBy('category')
            ->get();

        foreach ($templates as $template) {
            $this->line("  • {$template->name} ({$template->category})");
        }

        $this->newLine();
        $this->info('💡 Next steps:');
        $this->line('  1. Visit /reports to access the report builder');
        $this->line('  2. Create custom reports using the drag-and-drop interface');
        $this->line('  3. Schedule reports for automatic generation');
        $this->line('  4. Share reports with colleagues');
    }
} 