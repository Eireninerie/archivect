<?php
$pos ='.';
$title = 'About';

//sudo /opt/lampp/manager-linux-x64.run
include($pos.'./php/header.php');


?>
<div id='Search' class="boxed">
    <h1 >About</h1>
</div>
<div>
    <div class='boxed'>
        <h3>Hello!</h3>
        <p>My name is Eireni (pronounced Ee-ree-nee). I don't have a formal email for this project yet, so until I do, to contact me just search my name (correctly spelt!) on your social media of choice and send me a request.</p>
        <p>When I was doing my BArch I made an Access database of the firms I could find because a word document wasn't cutting it. I've not had any luck on the P1 job hunt yet so this has been a way to keep my word that I would eventually share it and to try to keep myself sane.</p>
        <p><a href='https://github.com/Eireninerie/archivect'>I'm still working on this.</a>
    </div>
    <div class='boxed' id="goals">
        <h3>Current Goals</h3> (in no particular order)
            <ul>
            <li>better accessibility. including making less text-heavy</li>
            <li>submission system for updating firm list and details</li>
            <li>more resources:
                <ul>
                    <li>a proper Resources page, with both digital workflow best practices and links to helpful websites for specific content such as accessibility, sustainability, theory, employment, etc.</li>
                    <li>a Diary page of affordable events around the country, with a postcode tool similar to the main search</li>
                </ul>
            </li>
            <li>more data:
                <ul>
                    <li>firms' software choices</li>
                    <li>projects lists (with basic data - there's plenty of wikis with detailed info that could be linked, but it would be nice to reference some data here). Long term dream would be the sectors list to be informed by projects list rather than manual input, but that would require a very robust submission ssystem and plenty of people</li>
                    <li>awards lists</li>
                </ul>
            </li>
            <li>firm timelines eg.
                <ul>
                    <li> date established,</li>
                    <li> dates of name changes</li>
                    <li> recruitment dates (eg Part 1 hires and ads)</li>
                </ul>
            </li>
            <li>fun themes. Long term I don't intend to change the general default style beyond functionality, legibility and accessibility, but I would like to make an opt-in 'fun' theme that people could vote on the style of, like a Neoclassical theme or a Halloween theme.</li>
            <li>data visualisations: a map, trends, etc.</li>
            <li>personal notes system - a device-only way to store notes such as 'emailed' or 'friend recommended' etc. Benefits of a device-only system: security/privacy, plus I don't have to worry about hosting it. Cons: transferring between devices and backups would be solely the responsibility of the user.</li>
        </ul>
    </div>
    <div class='boxed' id="ethos">
        <h3>Project Ethos</h3>
        <p>All data is or has been publicly available somewhere else first. I intend to start making sure every site I source I cache to archive.org for reference.</p>
        <p>This is fully intended to be a tool for students. At any stage. </p>
        <p>I'm not looking to make any money from this, so I will only use this to share whatever I want. But hosting and domains do cost money so I wouldn't mind help if you this think project is worth anything.</p>
        <p>I'm not using any AI because that kills the fun of it for me. It's a controversial topic, I may give my 2 cents on it in the soapbox page; but for now, unless I state otherwise, no ai has been used. Would love to bring others on board if they would like to join in.</p>
        <p>Regardless, I'm keeping this open source on <a href='https://github.com/Eireninerie/archivect'>Github</a>. Please feel free to look at my code for a free horror story and tell me about my errors. This specific page is intended for firms in the UK but if someone wants to set one up for another country that would be fun.</p>
        <p>I miss old internet. I know the styling here is a touch old-fashioned.</p>
    </div>
</div>
<?php
include($pos.'./php/footer.php');
?>