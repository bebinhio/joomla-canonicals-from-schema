# Dokumentacja: Canonical URLs from Sitemap (Joomla Extension)

## Wprowadzenie

Rozszerzenie dla systemu Joomla, służące do zarządzania linkami kanonicznymi oraz indeksowania ich bezpośrednio z mapy witryny (sitemap.xml). Główne zastosowanie to umożliwienie definiowania linków kanonicznych pomiędzy różnymi domenami (cross-domain), co jest szczególnie przydatne w przypadku serwisów wielojęzycznych na różnych domenach lub podczas migracji SEO.

---

## 1. Architektura i Zgodność Wersji

Rozszerzenie składa się z dwóch powiązanych elementów tworzących jeden produkt:
- **Komponent** (`com_canonicalurlsfromsitemap`): służy do zarządzania bazą linków oraz pobierania ich z mapy witryny.
- **Dodatek Systemowy** (`plg_system_canonicalurls`): przechwytuje zapytania do stron i wstrzykuje odpowiedni link kanoniczny do sekcji `<head>` dokumentu.

Zastosowana struktura to "Legacy MVC" typowa dla Joomla 3. Aby zapewnić kompatybilność w obrębie Joomla 3, 4 oraz 5, zastosowano zaktualizowane wywołania klas (np. `Route::_` zamiast `JRoute::_`, `HTMLHelper::_` zamiast `JHtml::_`). Pozwala to na działanie rozszerzenia na najnowszych wersjach, choć przy Joomla 5 może wymagać włączonego dodatku wstecznej kompatybilności "B/C plugin", jeśli natrafimy na specyficzne, starsze mechanizmy jądra J3.

---

## 2. Podsumowanie Funkcjonalności

- **Cross-Domain Canonicalization:** Przypisywanie linków kanonicznych wskazujących na zewnętrzne domeny (szczególnie przydatne w ekosystemach wielojęzycznych).
- **Sitemap Importer:** Automatyczne dodawanie i pobieranie bazy adresów URL po wczytaniu pliku `sitemap.xml`.
- **Wyszukiwarka adresów:** Komponent posiada wygodny filtr wyszukiwania adresów URL w panelu administracyjnym.
- **Zgodność wsteczna:** Kompatybilność od Joomla 3.8, przez 4.x, aż po wersję 5.x.
- **Baza danych przygotowana pod PRO:** Rozbudowana tabela bazy danych zawiera kolumny potrzebne do obsługi tagów `<title>` oraz `<meta robots>`.

---

## 3. Instalacja i Obsługa

### Instalacja pakietu
1. Pobierz plik `pkg_canonicalurls.zip`.
2. Zaloguj się do panelu administracyjnego Joomla.
3. Przejdź do **System -> Rozszerzenia (Zainstaluj)**.
4. Prześlij plik `pkg_canonicalurls.zip` do instalatora.
5. Po udanej instalacji upewnij się, że dodatek **System - Canonical URLs** jest aktywny (domyślnie skrypt instalacyjny powinien aktywować go automatycznie).

### Instrukcja obsługi
1. W panelu administracyjnym przejdź do **Komponenty -> Canonical URLs**.
2. Aby pobrać nowe linki, na samym dole listy wpisz pełny adres do swojej mapy witryny (np. `https://twojadomena.pl/sitemap.xml`) i kliknij przycisk **Crawl Sitemap**.
3. Na liście pojawią się wszystkie wyciągnięte adresy URL.
4. Użyj wyszukiwarki, aby znaleźć konkretny adres, po czym w jego wierszu wpisz w polu swój niestandardowy link kanoniczny.
5. Kliknij **Zapisz (Save)**. Dodatek systemowy od razu zacznie dodawać tag `rel="canonical"` w sekcji `<head>` wskazanych podstron na froncie sklepu/strony.

---

## 4. Potencjał Komercyjny (PRO)

Rozwiązanie to odróżnia się od większości popularnych wtyczek SEO tym, że zdejmuje sztuczne blokady nakładane na kanonikalizację w obrębie wyłącznie tej samej domeny bazowej.

### Wersja FREE (Obecna):
Daje użytkownikowi potężne narzędzie do hurtowego pobierania linków z sitemap.xml oraz wpisywania dowolnego (w tym cross-domain) adresu kanonicznego, co bywa niezwykle problematyczne we wbudowanych mechanizmach.

### Wersja PRO (Wdrożenie przyszłe):
Zostały już wgrane odpowiednie fundamenty w strukturze bazy danych (`title`, `meta_robots`).
Planowane funkcjonalności w wersji PRO:
- Niestandardowa nadpisana edycja tagu `<title>` dla każdego URL.
- Niestandardowa konfiguracja dyrektyw `<meta robots>` (np. `noindex, nofollow`).
- Masowa edycja w panelu administracyjnym z zaawansowanym filtrowaniem.

To narzędzie jest skierowane głównie do Agencji SEO oraz zaawansowanych webmasterów, którzy wymagają manualnej, granularnej i bezbłędnej kontroli nad kanonikalizacją w specyficznych ekosystemach wielu domen.
