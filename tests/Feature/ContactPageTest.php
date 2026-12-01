<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_contact_page_defaults_to_whatsapp_and_hides_partnership_panel(): void
    {
        config([
            'fotokita.contact.whatsapp' => '081234567890',
            'fotokita.contact.whatsapp_display' => '0812-3456-7890',
            'fotokita.contact.email' => 'kerjasama@fotokitaphotobooth.id',
            'fotokita.contact.instagram.handle' => '@fotokitaphotobooth',
            'fotokita.contact.instagram.url' => 'https://www.instagram.com/fotokitaphotobooth/',
            'fotokita.contact.tiktok.handle' => '@fotokitaphotobooth',
            'fotokita.contact.tiktok.url' => 'https://www.tiktok.com/@fotokitaphotobooth',
        ]);

        $response = $this->get(route('contact'))->assertOk();

        $response->assertSee('Momen berikutnya,');
        $response->assertSee('data-contact-tab="whatsapp"', false);
        $response->assertSee('data-contact-tab="email"', false);
        $response->assertSee('https://wa.me/6281234567890?text=', false);
        $response->assertSee('mailto:kerjasama@fotokitaphotobooth.id?subject=', false);
        $response->assertSee('Check our portfolio on');
        $response->assertSee('https://www.instagram.com/fotokitaphotobooth/', false);
        $response->assertSee('https://www.tiktok.com/@fotokitaphotobooth', false);

        // Panel WhatsApp aktif secara default; panel Kerja Sama tersembunyi (hidden) sampai tab diklik.
        $html = $response->getContent();
        preg_match('/<article[^>]*id="contact-panel-whatsapp"[^>]*>/', $html, $waTag);
        preg_match('/<article[^>]*id="contact-panel-email"[^>]*>/', $html, $emailTag);

        $this->assertNotEmpty($waTag);
        $this->assertNotEmpty($emailTag);
        $this->assertStringNotContainsString(' hidden', $waTag[0]);
        $this->assertStringContainsString(' hidden', $emailTag[0]);
    }

    public function test_contact_page_shows_partnership_panel_and_hides_whatsapp_when_email_tab_selected(): void
    {
        $response = $this->get(route('contact', ['tab' => 'email']))->assertOk();
        $html = $response->getContent();
        preg_match('/<article[^>]*id="contact-panel-whatsapp"[^>]*>/', $html, $waTag);
        preg_match('/<article[^>]*id="contact-panel-email"[^>]*>/', $html, $emailTag);

        $this->assertNotEmpty($waTag);
        $this->assertNotEmpty($emailTag);
        $this->assertStringContainsString(' hidden', $waTag[0]);
        $this->assertStringNotContainsString(' hidden', $emailTag[0]);
    }
}
