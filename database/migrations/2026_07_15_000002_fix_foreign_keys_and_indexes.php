<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function foreignKeyExists(string $table, string $constraint): bool
    {
        // Sqlite (used by the test suite) has no information_schema; use Laravel's schema inspector.
        if (DB::getDriverName() === 'sqlite') {
            return collect(Schema::getForeignKeys($table))
                ->contains(fn ($fk) => ($fk['name'] ?? null) === $constraint);
        }

        return DB::selectOne(
            "SELECT COUNT(*) AS cnt FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?",
            [$table, $constraint]
        )->cnt > 0;
    }

    private function indexExists(string $table, string $index): bool
    {
        // Sqlite (used by the test suite) has no information_schema; use Laravel's schema inspector.
        if (DB::getDriverName() === 'sqlite') {
            return Schema::hasIndex($table, $index);
        }

        return DB::selectOne(
            "SELECT COUNT(*) AS cnt FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?",
            [$table, $index]
        )->cnt > 0;
    }

    public function up(): void
    {
        if (!$this->foreignKeyExists('subscriptions', 'subscriptions_user_id_foreign')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }

        if (!$this->foreignKeyExists('subscription_items', 'subscription_items_subscription_id_foreign')) {
            Schema::table('subscription_items', function (Blueprint $table) {
                $table->foreign('subscription_id')->references('id')->on('subscriptions')->cascadeOnDelete();
            });
        }

        if (!$this->foreignKeyExists('support_token_replies', 'support_token_replies_sender_id_foreign')) {
            Schema::table('support_token_replies', function (Blueprint $table) {
                $table->foreign('sender_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }

        Schema::table('payments', function (Blueprint $table) {
            if (!$this->indexExists('payments', 'payments_user_type_status_idx')) {
                $table->index(['user_id', 'type', 'status'], 'payments_user_type_status_idx');
            }
            if (!$this->indexExists('payments', 'payments_intent_status_idx')) {
                $table->index(['stripe_payment_intent_id', 'status'], 'payments_intent_status_idx');
            }
            if (!$this->indexExists('payments', 'payments_status_paid_at_idx')) {
                $table->index(['status', 'paid_at'], 'payments_status_paid_at_idx');
            }
        });

        Schema::table('profiles', function (Blueprint $table) {
            if (!$this->indexExists('profiles', 'profiles_status_idx')) {
                $table->index(['status'], 'profiles_status_idx');
            }
            if (!$this->indexExists('profiles', 'profiles_status_featured_idx')) {
                $table->index(['status', 'is_featured'], 'profiles_status_featured_idx');
            }
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            if (!$this->indexExists('blog_posts', 'blog_posts_status_published_idx')) {
                $table->index(['status', 'published_at'], 'blog_posts_status_published_idx');
            }
        });

        Schema::table('addon_user', function (Blueprint $table) {
            if (!$this->indexExists('addon_user', 'addon_user_user_purchased_idx')) {
                $table->index(['user_id', 'purchased_at'], 'addon_user_user_purchased_idx');
            }
        });

        Schema::table('update_requests', function (Blueprint $table) {
            if (!$this->indexExists('update_requests', 'update_requests_user_free_created_idx')) {
                $table->index(['user_id', 'is_free_update', 'created_at'], 'update_requests_user_free_created_idx');
            }
        });

        Schema::table('notifications', function (Blueprint $table) {
            if (!$this->indexExists('notifications', 'notifications_notifiable_read_idx')) {
                $table->index(['notifiable_id', 'notifiable_type', 'read_at'], 'notifications_notifiable_read_idx');
            }
        });

        Schema::table('support_tokens', function (Blueprint $table) {
            if (!$this->indexExists('support_tokens', 'support_tokens_status_idx')) {
                $table->index('status');
            }
            if (!$this->indexExists('support_tokens', 'support_tokens_priority_idx')) {
                $table->index('priority');
            }
            if (!$this->indexExists('support_tokens', 'support_tokens_category_idx')) {
                $table->index('category');
            }
        });

        if (DB::getDriverName() !== 'sqlite') {
            if (!$this->indexExists('support_tokens', 'ft_support_search')) {
                DB::statement('ALTER TABLE support_tokens ADD FULLTEXT ft_support_search (token_number, subject)');
            }
        } else {
            Schema::table('support_tokens', function (Blueprint $table) {
                if (!$this->indexExists('support_tokens', 'ft_support_search')) {
                    $table->index(['token_number', 'subject'], 'ft_support_search');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('subscription_items', function (Blueprint $table) {
            $table->dropForeign(['subscription_id']);
        });

        Schema::table('support_token_replies', function (Blueprint $table) {
            $table->dropForeign(['sender_id']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('payments_user_type_status_idx');
            $table->dropIndex('payments_intent_status_idx');
            $table->dropIndex('payments_status_paid_at_idx');
        });

        Schema::table('profiles', function (Blueprint $table) {
            $table->dropIndex('profiles_status_idx');
            $table->dropIndex('profiles_status_featured_idx');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropIndex('blog_posts_status_published_idx');
        });

        Schema::table('addon_user', function (Blueprint $table) {
            $table->dropIndex('addon_user_user_purchased_idx');
        });

        Schema::table('update_requests', function (Blueprint $table) {
            $table->dropIndex('update_requests_user_free_created_idx');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_notifiable_read_idx');
        });

        Schema::table('support_tokens', function (Blueprint $table) {
            $table->dropIndex('ft_support_search');
            $table->dropIndex(['status']);
            $table->dropIndex(['priority']);
            $table->dropIndex(['category']);
        });
    }
};
