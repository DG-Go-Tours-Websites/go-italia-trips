import glob,re
def rd(p): return open(p,encoding='utf-8').read()
def wr(p,s): open(p,'w',encoding='utf-8',newline='').write(s)
exact=[
 ('Slow or active, scenic or full of culture, with a glass of Riesling or a private driver.','Romantic, family, foodie or solo: choose the trip that fits you.'),
 ('Slow, scenic, luxury, food and wine, cultural or active: choose how you like to travel','Couples, families, first-timers, food lovers, honeymooners or solo: choose your traveler type'),
 ('Quedlinburg, Saxon Switzerland, Cochem, Hiddensee and Gengenbach: towns and landscapes many itineraries skip.','Rome, Venice, Florence, the Amalfi Coast, Sicily, Sardinia, Puglia and the places in between.'),
 ('Quedlinburg, Saxon Switzerland, Cochem, Hiddensee and Gengenbach','Rome, Venice, Florence, the Amalfi Coast and Sicily'),
 ('fairytale towns, river valleys and the Baltic coast','art cities, coastlines and countryside'),
 ('fairytale towns, river valleys and island escapes','art cities, coastlines and countryside'),
 ("Tours Through *Fairytale Towns*","Find the Best *Value Vacation*"),
 ("Tailor-Made Tours of *Germany\'s Fairytale Towns*","Find the Best Value *Trip to Italy*"),
 ('Would you like to visit Quedlinburg or Cochem?','Would you like to visit Rome or Venice?'),
 ("['Quedlinburg', '🏘️'], ['Cochem', '🏰']","['Rome', '🏘️'], ['Venice', '🏰']"),
 ('favourite','favorite'),('other travellers','other travelers'),
 ('Go Germany Tours','Go Italia Trips'),
]
files=[p for r in ['resources/views','app','config','database/seeders','tests'] for p in glob.glob(r+'/**/*.php',recursive=True)
       if not re.search(r'test-home|hero-old|home-old-2|hero-section|partials[\/]home[\/]|germany-map|CatalogSeeder|ContentSeeder|TravelStyleSeeder|MoreSample|FiveTours|PackageContent|MoreBlog|TourTypeFaq|ImageSeeder|seeders[\/]data|ItalySeeder',p)]
for p in files:
    s=rd(p); o=s
    for a,b in exact: s=s.replace(a,b)
    if not p.startswith('tests'):
        s=re.sub(r'\bGermany\b','Italy',s); s=re.sub(r'\bGerman\b','Italian',s)
    if p.endswith("why.blade.php"):
        s=re.sub(r'\s*<x-germany-map class="pointer-events-none[^>]*/>','',s); s=re.sub(r'\s*<div class="hidden xl:flex[^>]*><x-germany-map[^>]*/></div>','',s)
    if s!=o: wr(p,s); print(p)
p='resources/css/app.css'; s=rd(p)
s=s.replace('.quiz-light #quote .btn { color: #fff; }','.quiz-light #quote .btn { color: #fff; }\n.quiz-light #quote, .quiz-light #quote [x-ref], .quiz-light #quote > div { min-height: 0 !important; }'); wr(p,s)
