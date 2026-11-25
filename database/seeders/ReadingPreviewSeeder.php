<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReadingPreviewSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        DB::transaction(function () {
            $post = Post::firstOrCreate(['slug' => 'designing-for-the-long-read'], [
                'title' => 'Designing for the long read',
                'excerpt' => 'A practical guide to line length, useful headings, and the small details that help a reader find their place again.',
                'cover_image' => '/images/reading-specimen.webp',
                'cover_image_alt' => 'Serif letters on a green specimen sheet, marked with orange baseline and cap-height guides.',
                'content' => <<<'HTML'
<p>Picture someone halfway through a tutorial on a train. They look up to check the station. When they look down again, can they find the sentence they were reading? That tiny interruption is a good test for a blog layout. A page can look beautiful in a screenshot and still make that reader start the paragraph over.</p>
<p>Here is a small exercise you can try with a page of your own. Pick an article long enough to scroll, open it on a phone and a laptop, and work through four decisions. Use a real draft. A heading that wraps and a paragraph with a long link will teach you more than a block of placeholder text.</p>
<h2 id="measure-the-line">Start with the length of a line</h2>
<p>Open the article on your widest screen. Follow a sentence to the right edge, then notice how far your eyes travel back to pick up the next line. If you land one line too high or low, narrow the column and try again. Keep the navigation and the cover free to use the extra space.</p>
<p>I like to begin a text column at around 65 characters and adjust it with the actual typeface in place. In CSS, the <code>ch</code> unit takes its width from the zero character. A paragraph full of wide letters and a line of punctuation will occupy that space differently. Treat the number as a starting point.</p>
<pre><code>.reading-column {
    width: min(100% - 2.5rem, 65ch);
    margin-inline: auto;
    font-family: Georgia, serif;
    line-height: 1.8;
}</code></pre>
<p>Now enlarge the text in your browser. The words should wrap and the page should grow vertically. A long command may need its own horizontal scrollbar. Give that scrollbar to the code block so the page itself stays still under the reader’s thumb.</p>
<h2 id="name-the-sections">Give each section a job</h2>
<p>Imagine returning to the tutorial tomorrow with one question. Which heading would you tap? A heading like “Implementation” asks the reader to remember what the author put there. “Keep the text column narrow” tells them what they will find before they commit to the jump.</p>
<p>One editing trick is to copy only the headings onto a blank page. Read them in order, then in reverse. In order, they should describe the path through the piece. In reverse, each should still make sense as a destination on its own. When two headings could trade places without changing either meaning, give them more specific names.</p>
<blockquote><p>A table of contents doubles as a test of the writing. If the outline is hard to use, start by editing the headings.</p></blockquote>
<h2 id="design-the-return-trip">Design the return trip</h2>
<p>A reader might follow a link to an example, send a section to a teammate, or close the tab before lunch. Give each important heading an address that survives the trip. A short fragment such as <code>#measure-the-line</code> fits in a message and leads back to a precise part of the article.</p>
<p>Try opening a section link in a fresh tab. Check where the first line lands. A sticky navigation bar can cover the heading even when the browser scrolls to exactly the right coordinate. Leave room above a target with <code>scroll-margin-top</code>, then check it again after the page finishes loading its fonts and images.</p>
<p>On a laptop there may be room for a persistent outline alongside the article. On a phone, a compact list near the introduction lets the reader choose a section before settling into the text. Once they make a choice, return the space to the article.</p>
<h2 id="read-one-section-aloud">Read one section aloud</h2>
<p>Choose the most technical paragraph in the draft. Read it aloud at a pace you could sustain while explaining the idea to someone beside you. Mark the places where you stop to translate your own phrasing. Often a sentence with three qualifications wants to become a short example and a separate note about its limits.</p>
<p>Before publishing, make one last pass with the article open in its final layout.</p>
<ul><li>Follow a section link and read the first sentence without scrolling.</li><li>Copy the code sample and check it against the explanation.</li><li>Increase the text size and read the longest line on a phone.</li><li>Look away for a moment, then find your place again.</li></ul>
<p>The last check is my favorite. It brings the decision back to that person on the train. A heading, a little white space, and a line that ends where the eye expects it to can make the difference between finishing the thought and losing it.</p>
HTML,
                'is_published' => true,
                'published_at' => now(),
            ]);

            if ($post->wasRecentlyCreated) {
                foreach (['Web design', 'Typography'] as $topic) {
                    $tag = Tag::firstOrCreate(['name' => $topic]);
                    $post->tags()->attach($tag);
                }
            }
        });
    }
}

