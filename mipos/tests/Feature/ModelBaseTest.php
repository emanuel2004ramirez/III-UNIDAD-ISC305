<?php

namespace Tests\Feature;

use App\Models\ModelBase;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ModelBaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_model_records_the_authenticated_actor_on_each_write(): void
    {
        Schema::create('audit_samples', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $creator = User::factory()->create();
        $editor = User::factory()->create();

        $this->actingAs($creator);
        $sample = AuditSample::create(['name' => 'Original']);
        $this->assertEquals($creator->id, $sample->fresh()->created_by);

        $this->actingAs($editor);
        $sample->update(['name' => 'Editado']);
        $this->assertEquals($editor->id, $sample->fresh()->updated_by);

        $this->actingAs($creator);
        $sample->name = 'Cambio sin guardar';
        $sample->delete();
        $this->assertSoftDeleted($sample);
        $deleted = AuditSample::onlyTrashed()->findOrFail($sample->id);
        $this->assertEquals($creator->id, $deleted->deleted_by);
        $this->assertEquals($editor->id, $deleted->updated_by);
        $this->assertSame('Editado', $deleted->name);

        $deleted->restore();
        $restored = AuditSample::findOrFail($sample->id);
        $this->assertNull($restored->deleted_by);
        $this->assertEquals($creator->id, $restored->updated_by);
    }
}

class AuditSample extends ModelBase
{
    protected $fillable = ['name'];
}
