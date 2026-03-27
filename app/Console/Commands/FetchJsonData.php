<?php

namespace App\Console\Commands;

use App\Models\Comment;
use App\Models\ExternalUser;
use App\Models\Post;
use App\Services\Utils\JsonPlaceHolderServiceInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FetchJsonData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-json-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(JsonPlaceHolderServiceInterface $service)
    {
          DB::beginTransaction();

         try {
            $this->fetchUsers($service);
            $this->fetchPosts($service);
            $this->fetchComments($service);

            DB::commit();
            $this->info('All data fetched successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }

    private function fetchUsers($service)
    {
        $users = $service->fetch('users');

        foreach ($users as $user) {
            ExternalUser::updateOrCreate(
                ['external_id' => $user['id']],
                [
                    'username' => $user['username'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                ]
            );
        }
    }

    private function fetchPosts($service)
    {
        $posts = $service->fetch('posts');

        foreach ($posts as $post) {
            $user = ExternalUser::where('external_id', $post['userId'])->first();

            Post::updateOrCreate(
                ['external_id' => $post['id']],
                [
                    'title' => $post['title'],
                    'body' => $post['body'],
                    'external_user_id' => $user?->id
                ]
            );
        }
    }

    private function fetchComments($service)
    {
        $comments = $service->fetch('comments');

        foreach ($comments as $comment) {
            $post = Post::where('external_id', $comment['postId'])->first();

            Comment::updateOrCreate(
                ['external_id' => $comment['id']],
                [
                    'name' => $comment['name'],
                    'email' => $comment['email'],
                    'body' => $comment['body'],
                    'post_id' => $post?->id
                ]
            );
        }
    }

}
