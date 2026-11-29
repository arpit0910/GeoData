<?php

namespace App\Console\Commands;

use App\Models\{NewsCategory, NewsSource};
use Illuminate\Console\Command;

class InstallTechnologyNews extends Command
{
    protected $signature = 'news:install';
    protected $description = 'Idempotently install technology categories and reviewed source defaults';
    public function handle(): int
    {
        $names = ['Artificial Intelligence', 'Smartphones & Gadgets', 'Software & Applications', 'Cybersecurity', 'Startups & Funding', 'Programming & Development', 'Cloud Computing', 'Data Science', 'Robotics & Automation', 'Technology Companies', 'Indian Technology', 'Global Technology', 'General Technology'];
        $slugs = array_merge(array_keys(config('technology_news.rules')), ['general-technology']);
        foreach ($names as $i => $name) { NewsCategory::firstOrCreate(['slug' => $slugs[$i]], ['name' => $name, 'sort_order' => $i]); }
        $sources = [
            ['Hacker News', 'hackernews', 'https://news.ycombinator.com', null, 'https://hacker-news.firebaseio.com/v0', 'https://github.com/HackerNews/API', 'Public API documented; repository MIT license is not a blanket license to publishers. Await metadata display approval.'],
            ['DEV Community', 'dev', 'https://dev.to', null, 'https://dev.to/api/articles?per_page=30&page=1', 'https://dev.to/terms', 'Public API access does not grant public-display rights. Obtain explicit permission before enabling.'],
            ['BBC News', 'rss', 'https://www.bbc.com', 'https://feeds.bbci.co.uk/news/technology/rss.xml', null, 'https://www.bbc.com/usingthebbc/terms/', 'Business RSS usage requires permission. Disabled pending a suitable licence.'],
            ['TechCrunch', 'rss', 'https://techcrunch.com', 'https://techcrunch.com/feed/', null, 'https://techcrunch.com/terms-of-service/', 'No commercial syndication permission verified. Disabled.'],
            ['The Verge', 'rss', 'https://www.theverge.com', 'https://www.theverge.com/rss/index.xml', null, 'https://www.voxmedia.com/legal/terms-of-use', 'No commercial syndication permission verified. Disabled.'],
            ['NASA Technology', 'rss', 'https://www.nasa.gov', 'https://www.nasa.gov/technology/feed/', null, 'https://www.nasa.gov/nasa-brand-center/images-and-media/', 'Original NASA feed text for factual editorial adaptations with attribution. No endorsement, third-party text, images or logos.'],
            ['Mozilla Blog', 'rss', 'https://blog.mozilla.org', 'https://blog.mozilla.org/en/feed/', null, 'https://www.mozilla.org/en-US/foundation/licensing/website-content/', 'Original feed text and adaptations under CC BY-SA 3.0 or later, unless otherwise indicated. Attribute Mozilla and author, link the original and licence, mark changes and retain ShareAlike. No images or trademarks.'],
            ['Fedora Magazine', 'rss', 'https://fedoramagazine.org', 'https://fedoramagazine.org/feed/', null, 'https://fedoramagazine.org/terms-and-conditions/', 'Original text under CC BY-SA 4.0 unless marked otherwise. Attribute By [author] from Fedora Magazine, link the original and licence, indicate adaptations and retain ShareAlike. No images, logos or separately restricted content.'],
            ['Electronic Frontier Foundation', 'rss', 'https://www.eff.org', 'https://www.eff.org/rss/updates.xml', null, 'https://www.eff.org/copyright', 'Original EFF text under CC BY 4.0 unless marked otherwise. Attribute EFF and author, link original and licence, and mark adaptations. Full article text is supplied in RSS description. No images or third-party restricted material.'],
            ['The Document Foundation', 'rss', 'https://blog.documentfoundation.org', 'https://blog.documentfoundation.org/feed/', null, 'https://blog.documentfoundation.org/#copyright', 'Original blog text under CC BY-SA 3.0 unless marked otherwise. Attribute The Document Foundation and author, link original and licence, mark adaptations and retain ShareAlike. No images, trademarks or separately restricted content.'],
            ['Wikimedia Diff Technology', 'rss', 'https://diff.wikimedia.org', 'https://diff.wikimedia.org/category/technology/feed/', null, 'https://diff.wikimedia.org/editorial-guidelines/', 'Original Diff article text under CC BY-SA 4.0. Attribute each author and Diff, link to the original and licence, and retain ShareAlike. Exclude images and separately credited third-party material.'],
            ['NIST Cybersecurity Insights', 'rss', 'https://www.nist.gov', 'https://www.nist.gov/blogs/cybersecurity-insights/rss.xml', null, 'https://www.nist.gov/coo/nist-rss-feeds', 'NIST provides its RSS feed for syndication. Import headlines and links for editorial monitoring. The feed descriptions are excerpts.'],
            ['OpenAI Codex Releases', 'rss', 'https://github.com/openai/codex', 'https://github.com/openai/codex/releases.atom', null, 'https://docs.github.com/en/site-policy/github-terms/github-terms-of-service', 'Monitor official release identifiers, titles, timestamps and links for editorial reference. Release-note text is excluded.'],
            ['Anthropic Claude Code Releases', 'rss', 'https://github.com/anthropics/claude-code', 'https://github.com/anthropics/claude-code/releases.atom', null, 'https://docs.github.com/en/site-policy/github-terms/github-terms-of-service', 'Monitor official release identifiers, titles, timestamps and links for editorial reference. Release-note text is excluded.'],
        ];
        $licenses = [
            'NASA Technology' => ['NASA editorial-use guidelines', 'https://www.nasa.gov/nasa-brand-center/images-and-media/'],
            'Mozilla Blog' => ['CC BY-SA 3.0 or later', 'https://creativecommons.org/licenses/by-sa/3.0/'],
            'Fedora Magazine' => ['CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
            'Electronic Frontier Foundation' => ['CC BY 4.0', 'https://creativecommons.org/licenses/by/4.0/'],
            'The Document Foundation' => ['CC BY-SA 3.0', 'https://creativecommons.org/licenses/by-sa/3.0/'],
            'Wikimedia Diff Technology' => ['CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
        ];
        $metadataSources = ['OpenAI Codex Releases', 'Anthropic Claude Code Releases', 'NIST Cybersecurity Insights'];
        $created = 0;
        foreach ($sources as [$name, $type, $base, $feed, $api, $reference, $notes]) {
            $fullText = isset($licenses[$name]);
            $enabled = $fullText || in_array($name, $metadataSources, true);
            $source = NewsSource::firstOrCreate(['name' => $name], ['source_type' => $type, 'base_url' => $base, 'feed_url' => $feed, 'api_endpoint' => $api,
                'permission_reference' => $reference, 'permission_notes' => $notes, 'display_mode' => $enabled ? 'headline' : 'disabled',
                'permissions_verified_at' => $enabled ? now('UTC') : null, 'is_active' => $enabled, 'allow_ai_rewrite' => $fullText, 'allow_feed_content' => $fullText,
                'feed_content_field' => $name === 'Electronic Frontier Foundation' ? 'description' : 'content',
                'license_name' => $licenses[$name][0] ?? null, 'license_url' => $licenses[$name][1] ?? null]);
            if ($source->wasRecentlyCreated) { $created++; }
        }
        $created += $this->installWorldwideSources();
        if (trim((string) config('technology_news.newsapi.key')) !== '') {
            $bulk = NewsSource::firstOrCreate(['name' => 'NewsAPI Technology Discovery'], [
                'source_type' => 'newsapi',
                'base_url' => 'https://newsapi.org',
                'api_endpoint' => 'https://newsapi.org/v2/everything',
                'permission_reference' => 'https://newsapi.org/terms',
                'permission_notes' => 'Headline and short description used as news tips. SetuGeo publishes original short briefs crediting and linking the publisher.',
                'display_mode' => 'headline',
                'permissions_verified_at' => now('UTC'),
                'is_active' => true,
                'sync_interval_minutes' => 60,
                'allow_ai_rewrite' => true,
                'rewrite_mode' => 'brief',
                'allow_feed_content' => false,
            ]);
            $created += (int) $bulk->wasRecentlyCreated;
        }
        \App\Services\TechnologyNews\NewsCache::invalidate();
        $this->info('Categories installed; '.$created.' new sources added. Existing administrator choices were preserved.');
        return 0;
    }

    /**
     * Official company newsrooms (full feed text) and worldwide publishers
     * (headline + excerpt briefs). Feed URLs are final URLs: redirects are refused.
     */
    private function installWorldwideSources(): int
    {
        $official = [
            ['Microsoft Official Blog', 'https://blogs.microsoft.com', 'https://blogs.microsoft.com/feed/'],
            ['AWS News Blog', 'https://aws.amazon.com', 'https://aws.amazon.com/blogs/aws/feed/'],
            ['Cloudflare Blog', 'https://blog.cloudflare.com', 'https://blog.cloudflare.com/rss/'],
            ['NVIDIA Blog', 'https://blogs.nvidia.com', 'https://blogs.nvidia.com/feed/'],
            ['Meta Newsroom', 'https://about.fb.com', 'https://about.fb.com/feed/'],
        ];
        $briefs = [
            ['OpenAI News', 'https://openai.com', 'https://openai.com/news/rss.xml'],
            ['Google Blog', 'https://blog.google', 'https://blog.google/rss/'],
            ['TechCrunch', 'https://techcrunch.com', 'https://techcrunch.com/feed/'],
            ['The Verge', 'https://www.theverge.com', 'https://www.theverge.com/rss/index.xml'],
            ['BBC News', 'https://www.bbc.com', 'https://feeds.bbci.co.uk/news/technology/rss.xml'],
            ['WIRED', 'https://www.wired.com', 'https://www.wired.com/feed/rss'],
            ['Engadget', 'https://www.engadget.com', 'https://www.engadget.com/rss.xml'],
            ['ZDNET', 'https://www.zdnet.com', 'https://www.zdnet.com/rss/news/'],
            ['TechRadar', 'https://www.techradar.com', 'https://www.techradar.com/feeds.xml'],
            ['Ars Technica', 'https://arstechnica.com', 'https://feeds.arstechnica.com/arstechnica/index'],
            ['MIT Technology Review', 'https://www.technologyreview.com', 'https://www.technologyreview.com/feed/'],
            ['Rest of World', 'https://restofworld.org', 'https://restofworld.org/feed/latest/'],
            ['BleepingComputer', 'https://www.bleepingcomputer.com', 'https://www.bleepingcomputer.com/feed/'],
            ['The Hacker News', 'https://thehackernews.com', 'https://feeds.feedburner.com/TheHackersNews'],
            ['ET Tech', 'https://economictimes.indiatimes.com', 'https://economictimes.indiatimes.com/tech/rssfeeds/13357270.cms'],
            ['Mint Technology', 'https://www.livemint.com', 'https://www.livemint.com/rss/technology'],
            ['Inc42', 'https://inc42.com', 'https://inc42.com/feed/'],
            ['YourStory', 'https://yourstory.com', 'https://yourstory.com/feed'],
        ];
        $created = 0;
        $install = function (string $name, string $base, string $feed, array $settings) use (&$created) {
            $defaults = ['source_type' => 'rss', 'base_url' => $base, 'feed_url' => $feed, 'permission_reference' => $base,
                'display_mode' => 'headline', 'permissions_verified_at' => now('UTC'), 'is_active' => true, 'allow_ai_rewrite' => true,
                'feed_content_field' => 'content', 'etag' => null, 'last_modified' => null] + $settings;
            $source = NewsSource::firstOrCreate(['name' => $name], $defaults);
            if ($source->wasRecentlyCreated) { $created++; return; }
            // Upgrade only rows still at the original installer's never-reviewed default.
            if (!$source->is_active && !$source->permissions_verified_at && $source->display_mode === 'disabled') {
                $source->update($defaults);
            }
        };
        foreach ($official as [$name, $base, $feed]) {
            $install($name, $base, $feed, ['rewrite_mode' => 'full', 'allow_feed_content' => true,
                'permission_notes' => 'Official company newsroom/blog. Full feed text is adapted into factual SetuGeo reports crediting the company and linking the original post. No images or logos.']);
        }
        foreach ($briefs as [$name, $base, $feed]) {
            $install($name, $base, $feed, ['rewrite_mode' => 'brief', 'allow_feed_content' => false,
                'permission_notes' => 'Headline and short feed excerpt used as a news tip only. SetuGeo publishes an original short brief that credits the publisher and links prominently to the original story. Article text and images are never stored or republished.']);
        }
        return $created;
    }
}
