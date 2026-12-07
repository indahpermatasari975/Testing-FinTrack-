<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $categoriesHaveOwner = Schema::hasColumn('categories', 'user_id');
        $accountsHaveOwner = Schema::hasColumn('accounts', 'user_id');

        if (! $categoriesHaveOwner && DB::table('categories')->exists()) {
            throw new RuntimeException(
                'Existing categories have no recorded owner. Assign each category to a user before migrating.'
            );
        }

        if ($categoriesHaveOwner && DB::table('categories')->whereNull('user_id')->exists()) {
            throw new RuntimeException(
                'Some categories have no recorded owner. Assign each category to a user before migrating.'
            );
        }

        if (! $categoriesHaveOwner && DB::table('accounts')->exists()) {
            throw new RuntimeException(
                'Accounts cannot be checked because their categories have no recorded owner.'
            );
        }

        if ($accountsHaveOwner && $categoriesHaveOwner && DB::table('accounts')
            ->leftJoin('users', 'users.id', '=', 'accounts.user_id')
            ->leftJoin('categories', 'categories.id', '=', 'accounts.category_id')
            ->where(function ($query): void {
                $query->whereNull('users.id')
                    ->orWhereNull('categories.user_id')
                    ->orWhereColumn('accounts.user_id', '!=', 'categories.user_id');
            })
            ->exists()) {
            throw new RuntimeException(
                'Account ownership does not match its category. Resolve the ownership before migrating.'
            );
        }

        if (! $accountsHaveOwner && $categoriesHaveOwner && DB::table('accounts')
            ->leftJoin('categories', 'categories.id', '=', 'accounts.category_id')
            ->whereNull('categories.user_id')
            ->exists()) {
            throw new RuntimeException(
                'Some accounts cannot inherit an owner from their category. Resolve the ownership before migrating.'
            );
        }

        if (! $categoriesHaveOwner) {
            Schema::table('categories', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable();
            });

            Schema::table('categories', function (Blueprint $table): void {
                $table->unsignedBigInteger('user_id')->nullable(false)->change();
                $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            });
        }

        if (! $accountsHaveOwner) {
            Schema::table('accounts', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable();
            });

            DB::table('accounts')
                ->whereNull('user_id')
                ->update([
                    'user_id' => DB::raw(
                        '(SELECT categories.user_id FROM categories WHERE categories.id = accounts.category_id)'
                    ),
                ]);

            if (DB::table('accounts')->whereNull('user_id')->exists()) {
                throw new RuntimeException(
                    'Some accounts could not inherit an owner from their category.'
                );
            }

            Schema::table('accounts', function (Blueprint $table): void {
                $table->unsignedBigInteger('user_id')->nullable(false)->change();
                $table->dropUnique('accounts_code_unique');
                $table->unique(['user_id', 'code']);
                $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (DB::table('categories')->exists() || DB::table('accounts')->exists()) {
            throw new RuntimeException(
                'Ownership columns cannot be removed while categories or accounts contain data.'
            );
        }

        Schema::table('accounts', function (Blueprint $table): void {
            $table->dropUnique('accounts_user_id_code_unique');
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->unique('code');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
