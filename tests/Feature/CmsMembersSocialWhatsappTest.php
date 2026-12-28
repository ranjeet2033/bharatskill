<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CmsMembersSocialWhatsappTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_update_members_social_links_and_whatsapp_message(): void
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        // 1. Default contact & company pages do not contain Tech Era Computer
        $this->get('/contact-us')->assertStatus(200)->assertDontSee('Tech Era Computer', false)->assertSee('Hello+Bharat+SkillNova', false);
        $this->get('/company')->assertStatus(200)->assertSee('Hello+Bharat+SkillNova', false);

        // 2. Admin CMS content page loads with members, social_linkedin, and whatsapp_hello_message
        $this->actingAs($admin)->get('/admin/cms/content')
            ->assertStatus(200)
            ->assertSee('whatsapp_hello_message', false)
            ->assertSee('social_linkedin', false)
            ->assertSee('Corporate Board &amp; Advisory Members', false);

        // 3. Save updated member, social links, and WhatsApp greeting via CMS
        $this->actingAs($admin)->post('/admin/cms/content', [
            'site_whatsapp'          => '919651125382',
            'whatsapp_hello_message' => 'Hello Bharat SkillNova Team',
            'social_facebook'        => 'https://facebook.com/bharatskillnova',
            'social_instagram'       => 'https://instagram.com/bharatskillnova',
            'social_youtube'         => 'https://youtube.com/@bharatskillnova',
            'social_linkedin'        => 'https://linkedin.com/company/bharatskillnova',
            'social_twitter'         => 'https://x.com/bharatskillnova',
            'members' => [
                ['name' => 'Er. Deepak Kumar', 'role' => 'Founder & CMD', 'bio' => 'Leading Bharat SkillNova Mission.', 'color' => 'primary', 'icon' => 'fa-user-graduate'],
            ],
        ])->assertStatus(302);

        // 4. Verify public pages reflect updates immediately
        $this->get('/corporate-members')
            ->assertStatus(200)
            ->assertSee('Er. Deepak Kumar', false)
            ->assertSee('Founder &amp; CMD', false)
            ->assertSee('fa-user-graduate', false);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('https://facebook.com/bharatskillnova', false)
            ->assertSee('https://instagram.com/bharatskillnova', false)
            ->assertSee('https://youtube.com/@bharatskillnova', false)
            ->assertSee('https://linkedin.com/company/bharatskillnova', false)
            ->assertSee('https://x.com/bharatskillnova', false);

        $this->get('/contact-us')
            ->assertStatus(200)
            ->assertSee('phone=919651125382&text=Hello+Bharat+SkillNova+Team', false);
    }
}
