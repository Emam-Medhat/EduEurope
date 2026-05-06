import requests
from bs4 import BeautifulSoup
import json
import time

def scrape_scholarships_from_aggregator(url):
    """
    Scrapes scholarship summaries from a popular aggregator site.
    """
    print(f"Scraping scholarships from {url}...")
    headers = {
        'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
    }
    
    try:
        response = requests.get(url, headers=headers)
        response.raise_for_status()
        soup = BeautifulSoup(response.text, 'html.parser')
        
        scholarships = []
        # Target common patterns in scholarship listing sites
        # Note: This depends on the specific site structure
        items = soup.find_all('div', class_='post-content') or soup.find_all('article')
        
        for item in items[:10]: # Limit to 10 for demonstration
            title_elem = item.find('h2') or item.find('h3')
            link_elem = item.find('a')
            
            if title_elem and link_elem:
                title = title_elem.get_text(strip=True)
                link = link_elem.get('href')
                
                # Basic detail extraction
                desc = item.find('p')
                description = desc.get_text(strip=True) if desc else ""
                
                scholarships.append({
                    "title": title,
                    "url": link,
                    "description": description,
                    "source": url
                })
        
        return scholarships
    except Exception as e:
        print(f"Error scraping {url}: {e}")
        return []

def main():
    # Example sources
    sources = [
        "https://www.scholars4dev.com/category/target-group/developing-countries-scholarships/",
        "https://www.scholarshipsads.com/category/country/germany-scholarships/"
    ]
    
    all_scholarships = []
    for source in sources:
        all_scholarships.extend(scrape_scholarships_from_aggregator(source))
        time.sleep(1) # Polite scraping
    
    # Static data for MIT (as fallback/reference)
    mit_data = {
        "name_en": "Massachusetts Institute of Technology",
        "name_ar": "معهد ماساتشوستس للتكنولوجيا",
        "slug": "massachusetts-institute-of-technology",
        "city": "Cambridge",
        "country": "USA",
        "qs_ranking": 1,
        "acceptance_rate": 3.9,
        "tuition_info": "Tuition-free for families < $200k (starting 2025)",
        "website": "https://www.mit.edu"
    }

    data = {
        "mit_info": mit_data,
        "scraped_scholarships": all_scholarships
    }
    
    with open('real_data.json', 'w', encoding='utf-8') as f:
        json.dump(data, f, ensure_ascii=False, indent=4)
    
    print(f"Found {len(all_scholarships)} scholarships.")
    print("Data saved to real_data.json")

if __name__ == "__main__":
    main()
