<?php

namespace Tests\Feature;

use App\Enums\ExportFormat;
use App\Enums\ExportStatus;
use App\Enums\ExportType;
use App\Enums\OrganizationMemberStatus;
use App\Enums\OrganizationRole;
use App\Jobs\ProcessReportExport;
use App\Models\Organization;
use App\Models\ReportExport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Organization $organization;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->organization = Organization::factory()->create();
        $this->organization->members()->create([
            'user_id' => $this->user->id,
            'member_role' => OrganizationRole::Owner,
            'status' => OrganizationMemberStatus::Active,
        ]);
    }

    public function test_can_request_report_export()
    {
        Queue::fake();

        $response = $this->actingAs($this->user)
            ->postJson("/organizer/exports", [
                'report_type' => ExportType::ORDERS->value,
                'format' => ExportFormat::CSV->value,
            ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('report_exports', [
            'organization_id' => $this->organization->id,
            'report_type' => ExportType::ORDERS->value,
            'status' => ExportStatus::PENDING->value,
        ]);

        Queue::assertPushed(ProcessReportExport::class);
    }

    public function test_can_download_completed_export()
    {
        Storage::fake('private');
        Storage::disk('private')->put('exports/dummy.csv', 'test content');

        $export = ReportExport::create([
            'organization_id' => $this->organization->id,
            'report_type' => ExportType::ORDERS,
            'format' => ExportFormat::CSV,
            'status' => ExportStatus::COMPLETED,
            'file_path' => 'exports/dummy.csv',
            'expires_at' => now()->addDay(),
        ]);

        $response = $this->actingAs($this->user)
            ->get("/organizer/exports/{$export->public_id}/download");

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename=dummy.csv');
    }
}
