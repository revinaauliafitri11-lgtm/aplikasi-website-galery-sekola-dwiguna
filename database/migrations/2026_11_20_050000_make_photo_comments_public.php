<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('photo_comments', 'author_name')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        Schema::create('photo_comments_public', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('photo_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('author_name');
            $table->text('body');
            $table->timestamps();

            $table->index(['photo_id', 'created_at']);
        });

        $names = DB::table('users')->pluck('name', 'id');

        DB::table('photo_comments')->orderBy('id')->each(function (object $comment) use ($names): void {
            DB::table('photo_comments_public')->insert([
                'id' => $comment->id,
                'photo_id' => $comment->photo_id,
                'user_id' => $comment->user_id,
                'author_name' => $names[$comment->user_id] ?? 'Warga Sekolah Dwiguna',
                'body' => $comment->body,
                'created_at' => $comment->created_at,
                'updated_at' => $comment->updated_at,
            ]);
        });

        Schema::drop('photo_comments');
        Schema::rename('photo_comments_public', 'photo_comments');

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        if (! Schema::hasColumn('photo_comments', 'author_name')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        Schema::create('photo_comments_private', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('photo_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();

            $table->index(['photo_id', 'created_at']);
        });

        DB::table('photo_comments')->whereNotNull('user_id')->orderBy('id')->each(function (object $comment): void {
            DB::table('photo_comments_private')->insert([
                'id' => $comment->id,
                'photo_id' => $comment->photo_id,
                'user_id' => $comment->user_id,
                'body' => $comment->body,
                'created_at' => $comment->created_at,
                'updated_at' => $comment->updated_at,
            ]);
        });

        Schema::drop('photo_comments');
        Schema::rename('photo_comments_private', 'photo_comments');

        Schema::enableForeignKeyConstraints();
    }
};
