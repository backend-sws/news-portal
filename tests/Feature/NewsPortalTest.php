<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Category;
use App\Models\PollOption;
use App\Models\User;
use Database\Seeders\NewsPortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portal_pages_and_engagement_work(): void
    {
        $this->seed(NewsPortalSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('BHARAT')
            ->assertSee('LIVE')
            ->assertSee('yt-carousel-section')
            ->assertSee('yt-video-track')
            ->assertSee('All Channels')
            ->assertDontSee('FirstBihar')
            ->assertDontSee('68%');

        // YouTubeFeedService fetches & merges latest videos from both configured channels
        \Illuminate\Support\Facades\Http::fake([
            'https://www.youtube.com/feeds/videos.xml?channel_id=UCrxGiLZ6q4Aet0ad9DCE8og' => \Illuminate\Support\Facades\Http::response(
                '<?xml version="1.0" encoding="UTF-8"?>
                <feed xmlns:yt="http://www.youtube.com/xml/schemas/2015" xmlns="http://www.w3.org/2005/Atom">
                    <author><name>Bharat Live</name></author>
                    <entry>
                        <yt:videoId>vidCh1Old</yt:videoId>
                        <title>Channel 1 Older Video</title>
                        <published>2026-12-14T08:00:00+00:00</published>
                    </entry>
                </feed>',
                200
            ),
            'https://www.youtube.com/feeds/videos.xml?channel_id=UCriqacTpmPtndV-Bz9dwEUQ' => \Illuminate\Support\Facades\Http::response(
                '<?xml version="1.0" encoding="UTF-8"?>
                <feed xmlns:yt="http://www.youtube.com/xml/schemas/2015" xmlns="http://www.w3.org/2005/Atom">
                    <author><name>Panchnama</name></author>
                    <entry>
                        <yt:videoId>vidCh2New</yt:videoId>
                        <title>Channel 2 Newest Video</title>
                        <published>2026-12-14T11:00:00+00:00</published>
                    </entry>
                </feed>',
                200
            ),
        ]);

        $ytVideos = app(\App\Services\YouTubeFeedService::class)->getLatestVideos(16, true);
        $this->assertCount(2, $ytVideos);
        $this->assertSame('vidCh2New', $ytVideos[0]['video_id']);
        $this->assertSame(2, $ytVideos[0]['channel_slot']);
        $this->assertSame('vidCh1Old', $ytVideos[1]['video_id']);
        $this->assertSame(1, $ytVideos[1]['channel_slot']);
        $this->get('/category/sports')
            ->assertOk()
            ->assertSee('प्रमुख खबर')
            ->assertSee('अन्य श्रेणियाँ')
            ->assertSee('टेक & ऑटो');
        $this->get('/search?q=पटना')
            ->assertOk()
            ->assertSee('बिहार (38)')
            ->assertSee('झारखंड (24)')
            ->assertSee('बेगूसराय')
            ->assertSee('हज़ारीबाग');

        // English & Hinglish queries match Hindi news articles
        $this->get('/search?q=patna+metro')
            ->assertOk()
            ->assertSee('पटना मेट्रो');
        $this->get('/search?q=cricket')
            ->assertOk()
            ->assertSee('क्रिकेट');
        $this->get('/search?q=padtal')
            ->assertOk()
            ->assertSee('पड़ताल');

        $this->get('/login')->assertOk()
            ->assertSee('BHARAT')
            ->assertSee('LIVE')
            ->assertSee('LIVE TV')
            ->assertSee('Sign In to Your Account')
            ->assertDontSee('Quick Demo Accounts')
            ->assertDontSee('admin@bharatlive.test');
        $this->get('/apply-author')->assertOk()->assertSee('BHARAT')->assertSee('LIVE')->assertSee('Apply as Author / Reporter');

        $article = Article::query()->published()->whereNotNull('video_url')->firstOrFail();
        $this->get(route('portal.article', $article->slug))
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee('youtube.com/embed/')
            ->assertSee('Copy Link');

        $audioArticle = Article::query()->published()->whereNotNull('audio_url')->firstOrFail();
        $this->get(route('portal.article', $audioArticle->slug))
            ->assertOk()
            ->assertSee('audio-toggle-btn')
            ->assertSee('article-audio-el');

        // Public Legal, Sitemap, Contact, Advertise & Careers pages
        $this->get(route('portal.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<urlset', false)
            ->assertSee($article->slug);

        $this->get(route('portal.privacy'))->assertOk()->assertSee('Privacy Policy');
        $this->get(route('portal.terms'))->assertOk()->assertSee('Terms &amp; Conditions', false);
        $this->get(route('portal.contact'))->assertOk();
        $this->get(route('portal.advertise'))->assertOk();
        $this->get(route('portal.careers'))->assertOk()->assertSee('Senior Political');

        $this->post(route('portal.contact.store'), [
            'name' => 'Test Reader',
            'email' => 'reader@example.com',
            'subject' => 'Feedback',
            'message' => 'Great news coverage!',
        ])->assertRedirect()->assertSessionHas('success');

        $this->post(route('portal.advertise.store'), [
            'name' => 'Ad Manager',
            'company_name' => 'Bihar Motors',
            'email' => 'ads@biharmotors.test',
            'phone' => '9876543210',
            'ad_slot' => 'Header Banner',
            'message' => 'Looking for 1 month banner slot.',
        ])->assertRedirect()->assertSessionHas('success');

        $job = \App\Models\JobPosting::query()->firstOrFail();
        $this->post(route('portal.careers.apply', $job), [
            'applicant_name' => 'Candidate One',
            'email' => 'candidate@example.com',
            'phone' => '9876500112',
        ])->assertRedirect()->assertSessionHas('success');

        $option = PollOption::query()->firstOrFail();
        $initialVotes = $option->votes_count;
        $this->postJson(route('portal.poll.vote', $option))
            ->assertOk()
            ->assertJsonPath('already_voted', false)
            ->assertJsonPath('voted_option_id', $option->id);
        $this->assertSame($initialVotes + 1, $option->fresh()->votes_count);

        // Duplicate vote in same session does not double count
        $this->postJson(route('portal.poll.vote', $option))
            ->assertOk()
            ->assertJsonPath('already_voted', true);
        $this->assertSame($initialVotes + 1, $option->fresh()->votes_count);

        $initialLove = $article->reactions_love;
        $initialLike = $article->reactions_like;

        // First click increments love by +1
        $this->postJson(route('portal.article.react', $article), ['type' => 'love'])
            ->assertOk()
            ->assertJsonPath('user_reaction', 'love');
        $this->assertSame($initialLove + 1, $article->fresh()->reactions_love);

        // Clicking same reaction again toggles it off (cannot spam-inflate)
        $this->postJson(route('portal.article.react', $article), ['type' => 'love'])
            ->assertOk()
            ->assertJsonPath('user_reaction', null);
        $this->assertSame($initialLove, $article->fresh()->reactions_love);

        // Switching to like increments like by +1
        $this->postJson(route('portal.article.react', $article), ['type' => 'like'])
            ->assertOk()
            ->assertJsonPath('user_reaction', 'like');
        $this->assertSame($initialLike + 1, $article->fresh()->reactions_like);

        $initialReadSeconds = $article->total_read_seconds;
        $this->postJson(route('portal.article.read-ping', $article), ['seconds' => 15])->assertOk();
        $this->assertSame($initialReadSeconds + 15, $article->fresh()->total_read_seconds);
    }

    public function test_author_application_requires_admin_approval_before_login(): void
    {
        $this->seed(NewsPortalSeeder::class);

        $this->post('/register', [
            'name' => 'New Reporter',
            'email' => 'newreporter@bharatlive.test',
            'phone' => '9876543210',
            'district' => 'पटना',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('auth.login'));

        $applicant = User::query()->where('email', 'newreporter@bharatlive.test')->firstOrFail();
        $this->assertSame('pending', $applicant->application_status);
        $this->assertFalse($applicant->is_active);

        // Cannot login before Admin approval
        $this->post('/login', [
            'email' => 'newreporter@bharatlive.test',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $admin = User::query()->where('role', UserRole::Admin->value)->firstOrFail();

        // Admin can edit applicant details
        $this->actingAs($admin)->put(route('panel.users.update', $applicant), [
            'name' => 'Updated Applicant Name',
            'email' => 'newreporter@bharatlive.test',
            'phone' => '9876543210',
            'district' => 'पटना',
            'designation' => 'Bureau Reporter',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame('Updated Applicant Name', $applicant->fresh()->name);

        // Admin approves the application
        $this->actingAs($admin)->post(route('panel.users.applications.approve', $applicant))->assertRedirect();

        $applicant->refresh();
        $this->assertSame('approved', $applicant->application_status);
        $this->assertTrue($applicant->is_active);

        // Now applicant can login
        $this->post('/login', [
            'email' => 'newreporter@bharatlive.test',
            'password' => 'password123',
        ])->assertRedirect(route('panel.dashboard'));
    }

    public function test_multi_author_approval_and_rejection_workflow(): void
    {
        $this->seed(NewsPortalSeeder::class);

        $author = User::query()->where('role', UserRole::Author->value)->firstOrFail();
        $admin = User::query()->where('role', UserRole::Admin->value)->firstOrFail();
        $category = Category::query()->firstOrFail();

        $this->actingAs($author)->get(route('panel.users.index'))->assertForbidden();
        $this->actingAs($author)->get(route('panel.articles.review-queue'))->assertForbidden();

        // Author submits story with custom URL slug & WhatsApp share message -> PendingReview
        $this->actingAs($author)->post(route('panel.articles.store'), [
            'category_id' => $category->id,
            'title' => 'Author Story Pending Admin Approval',
            'slug' => 'Muzaffarpur Ground Report Custom',
            'share_message' => 'Muzaffarpur Exclusive: Breaking Update!',
            'content' => '<p>Detailed ground report from <strong>Muzaffarpur</strong>.</p>',
            'action' => 'publish',
        ])->assertRedirect(route('panel.articles.index'));

        $article = Article::query()->where('title', 'Author Story Pending Admin Approval')->firstOrFail();
        $this->assertSame(ArticleStatus::PendingReview, $article->status);
        $this->assertSame('muzaffarpur-ground-report-custom', $article->slug);
        $this->assertSame('Muzaffarpur Exclusive: Breaking Update!', $article->share_message);

        // Admin can preview pending article directly before publishing
        $this->actingAs($admin)->get(route('panel.articles.preview', $article))
            ->assertOk()
            ->assertSee('Admin Preview')
            ->assertSee($article->title);

        // Admin rejects with reason
        $this->actingAs($admin)->post(route('panel.articles.reject', $article), [
            'rejection_reason' => 'Please add district official quote.',
        ])->assertRedirect();

        $article->refresh();
        $this->assertSame(ArticleStatus::Rejected, $article->status);
        $this->assertSame('Please add district official quote.', $article->rejection_reason);

        // Admin approves & publishes
        $this->actingAs($admin)->post(route('panel.articles.publish', $article))->assertRedirect();
        $article->refresh();
        $this->assertSame(ArticleStatus::Published, $article->status);
        $this->assertNull($article->rejection_reason);
        $this->get(route('portal.article', 'muzaffarpur-ground-report-custom'))->assertOk()->assertSee($article->title);

        // Admin updates article custom slug and share message
        $this->actingAs($admin)->put(route('panel.articles.update', $article), [
            'category_id' => $category->id,
            'title' => $article->title,
            'slug' => 'muzaffarpur-updated-url',
            'share_message' => 'Updated WhatsApp Share Text',
            'content' => $article->content,
            'action' => 'publish',
        ])->assertRedirect(route('panel.articles.index'));
        $this->assertSame('muzaffarpur-updated-url', $article->fresh()->slug);
        $this->get(route('portal.article', 'muzaffarpur-updated-url'))
            ->assertOk()
            ->assertSee('Updated+WhatsApp+Share+Text');

        // Admin toggles category header & sidebar placement
        $initialSidebar = $category->show_in_sidebar;
        $this->actingAs($admin)->patch(route('panel.categories.toggle', $category), [
            'field' => 'show_in_sidebar',
        ])->assertRedirect();
        $this->assertSame(! $initialSidebar, $category->fresh()->show_in_sidebar);

        // Admin dashboard analytics & filtered panel tables render cleanly
        $this->actingAs($admin)->get(route('panel.dashboard'))
            ->assertOk()
            ->assertSee('Category Views Analytics')
            ->assertSee('District-Wise Reach Analytics');

        $this->actingAs($admin)->get(route('panel.articles.index', ['search' => 'पटना']))->assertOk();
        $this->actingAs($admin)->get(route('panel.users.index', ['role' => 'author']))->assertOk();
        $this->actingAs($admin)->get(route('panel.users.applications', ['status' => 'pending']))->assertOk();
        $this->actingAs($admin)->get(route('panel.categories.index', ['placement' => 'sidebar']))->assertOk();
        $this->actingAs($admin)->get(route('panel.web-stories.index'))->assertOk();
        $this->actingAs($admin)->get(route('panel.polls.index'))->assertOk();

        // Admin can deactivate and edit a poll's question + options
        $poll = \App\Models\Poll::query()->with('options')->firstOrFail();
        $this->actingAs($admin)->patch(route('panel.polls.toggle', $poll))->assertRedirect();
        $this->assertFalse($poll->fresh()->is_active);

        $firstOption = $poll->options->first();
        $this->actingAs($admin)->put(route('panel.polls.update', $poll), [
            'question' => 'Updated Poll Question?',
            'is_active' => '1',
            'existing_options' => [$firstOption->id => 'Updated Option 1'],
            'new_options' => ['Brand New Option'],
        ])->assertRedirect()->assertSessionHas('success');

        $poll->refresh()->load('options');
        $this->assertTrue($poll->is_active);
        $this->assertSame('Updated Poll Question?', $poll->question);
        $this->assertTrue($poll->options->pluck('label')->contains('Brand New Option'));
        $this->actingAs($admin)->get(route('panel.comments.index', ['status' => 'pending']))->assertOk();
        $this->actingAs($admin)->get(route('panel.settings.edit'))->assertOk();

        // Admin updates site branding, Bharat Live Gold palette, and 2nd Instagram/YouTube links
        $this->actingAs($admin)->put(route('panel.settings.update'), [
            'theme_palette' => 'bharat_gold',
            'brand_name_primary' => 'BIHAR',
            'brand_name_accent' => 'TODAY',
            'brand_tagline' => 'LIVE PORTAL',
            'company_name' => 'Bihar Today Media Pvt. Ltd.',
            'weather_city' => 'Patna',
            'social_instagram_2' => 'https://instagram.com/bharatlive2',
            'social_youtube_2' => 'https://youtube.com/@Panchnama',
        ])->assertRedirect()->assertSessionHas('success');

        $this->get('/')->assertOk()
            ->assertSee('theme-bharat-gold')
            ->assertSee('BIHAR')
            ->assertSee('TODAY')
            ->assertSee('Bihar Today Media Pvt. Ltd.')
            ->assertSee('https://instagram.com/bharatlive2')
            ->assertSee('https://youtube.com/@Panchnama');

        // Admin Ads & Banners manager works for multi-slot placements
        $this->actingAs($admin)->get(route('panel.ads.index'))->assertOk();
        $this->actingAs($admin)->post(route('panel.ads.store'), [
            'title' => 'Mid-Feed Sponsor Banner',
            'slot' => 'home_mid_banner',
            'image_url' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1200&q=80',
            'target_url' => 'https://www.bharatlive.co.in/',
        ])->assertRedirect()->assertSessionHas('success');

        $this->get('/')->assertOk()->assertSee('Mid-Feed Sponsor Banner');

        // Robust password change verifies current password
        $this->actingAs($admin)->put(route('panel.profile.password'), [
            'current_password' => 'wrong-password',
            'password' => 'NewStrongPass123',
            'password_confirmation' => 'NewStrongPass123',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($admin)->put(route('panel.profile.password'), [
            'current_password' => 'password',
            'password' => 'NewStrongPass123',
            'password_confirmation' => 'NewStrongPass123',
        ])->assertRedirect()->assertSessionHas('success');

        // Configurable MediaStorageService switches cleanly to Cloudflare R2 disk
        \Illuminate\Support\Facades\Storage::fake('r2');
        config(['filesystems.media_disk' => 'r2']);
        $fakeAudio = \Illuminate\Http\UploadedFile::fake()->create('report.mp3', 256, 'audio/mpeg');
        $storedPath = \App\Services\MediaStorageService::store($fakeAudio, 'articles/audio');
        \Illuminate\Support\Facades\Storage::disk('r2')->assertExists($storedPath);

        // Local public disk profile avatar upload & /storage/* serving without symlink
        \Illuminate\Support\Facades\Storage::fake('public');
        config(['filesystems.media_disk' => 'public']);
        $avatarFile = \Illuminate\Http\UploadedFile::fake()->image('reporter.png', 200, 200);
        $this->actingAs($author)->put(route('panel.profile.update'), [
            'name' => $author->name,
            'email' => $author->email,
            'avatar' => $avatarFile,
        ])->assertRedirect()->assertSessionHas('success');

        $author->refresh();
        $this->assertNotNull($author->avatar);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($author->avatar);
        $this->get('/storage/'.$author->avatar)->assertOk();
        $this->get('/storage/../../.env')->assertNotFound();
        $this->actingAs($author)->get(route('panel.dashboard'))
            ->assertOk()
            ->assertSee('/storage/'.$author->avatar);
        $this->actingAs($author)->get(route('panel.profile.edit'))
            ->assertOk()
            ->assertSee('data-media-preview', false)
            ->assertSee('avatar-preview');
        $this->actingAs($author)->get(route('panel.articles.create'))
            ->assertOk()
            ->assertSee('article-thumb-preview')
            ->assertSee('article-audio-preview');
        $this->actingAs($admin)->get(route('panel.settings.edit'))
            ->assertOk()
            ->assertSee('site-logo-preview')
            ->assertSee('site-favicon-preview');
        $this->actingAs($admin)->get(route('panel.web-stories.index'))
            ->assertOk()
            ->assertSee('ws-create-preview');

        $adminAvatar = \Illuminate\Http\UploadedFile::fake()->image('admin-set.png', 150, 150);
        $this->actingAs($admin)->put(route('panel.users.update', $author), [
            'name' => $author->name,
            'email' => $author->email,
            'avatar' => $adminAvatar,
            'password' => 'AuthorReset123',
            'password_confirmation' => 'AuthorReset123',
        ])->assertRedirect()->assertSessionHas('success');
        $author->refresh();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('AuthorReset123', $author->password));
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($author->avatar);
        $this->get('/storage/'.$author->avatar)->assertOk();

        // Non-admin cannot impersonate
        $this->actingAs($author)->post(route('panel.users.impersonate', $admin))->assertForbidden();

        // Admin impersonates an author, sees banner, and returns to Admin cleanly
        $this->actingAs($admin)->post(route('panel.users.impersonate', $author))
            ->assertRedirect(route('panel.dashboard'));
        $this->assertAuthenticatedAs($author);
        $this->get(route('panel.dashboard'))
            ->assertOk()
            ->assertSee('Impersonation Mode')
            ->assertSee('Exit &amp; Return to Admin', false);

        $this->post(route('panel.impersonate.leave'))
            ->assertRedirect(route('panel.users.index'));
        $this->assertAuthenticatedAs($admin);

        // Admin Inquiries & Careers panels
        $this->actingAs($admin)->get(route('panel.inquiries.index'))->assertOk();
        $this->actingAs($admin)->get(route('panel.careers.index'))->assertOk();
        $this->actingAs($admin)->post(route('panel.careers.store'), [
            'title' => 'Desk Sub-Editor',
            'department' => 'Editorial',
            'location' => 'पटना',
            'employment_type' => 'Full-time',
            'description' => 'Editing Hindi news copy and headlines.',
        ])->assertRedirect()->assertSessionHas('success');
    }
}
