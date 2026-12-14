import React from 'react';
import { Cookie } from 'lucide-react';
import { Language } from '../data/villaData';

export type CookieConsentChoice = 'all' | 'essential';

export const COOKIE_CONSENT_STORAGE_KEY = 'leonardo_cookie_consent_v1';

const COOKIE_BANNER_COPY: Record<
  Language,
  {
    title: string;
    message: string;
    moreInfo: string;
    essentialOnly: string;
    acceptAll: string;
  }
> = {
  hr: {
    title: 'Kolačići',
    message:
      'Koristimo kolačiće za ispravan rad stranice, pamćenje jezika i prikaz interaktivne karte.',
    moreInfo: 'Više',
    essentialOnly: 'Samo nužni',
    acceptAll: 'Prihvati',
  },
  sl: {
    title: 'Piškotki',
    message:
      'Uporabljamo piškotke za brezhibno delovanje strani, shranjevanje jezika in prikaz zemljevida.',
    moreInfo: 'Več',
    essentialOnly: 'Samo nujni',
    acceptAll: 'Sprejmi',
  },
  en: {
    title: 'Cookies',
    message:
      'We use cookies for essential site functionality, language preferences, and map display.',
    moreInfo: 'Details',
    essentialOnly: 'Essential only',
    acceptAll: 'Accept',
  },
  de: {
    title: 'Cookies',
    message:
      'Wir verwenden Cookies für die Funktion der Website, Ihre Sprachwahl und die Kartenansicht.',
    moreInfo: 'Details',
    essentialOnly: 'Nur notwendige',
    acceptAll: 'Akzeptieren',
  },
};

interface CookieConsentBannerProps {
  lang: Language;
  isOpen: boolean;
  onSelectConsent: (choice: CookieConsentChoice) => void;
  onOpenPolicy: () => void;
}

export const CookieConsentBanner: React.FC<CookieConsentBannerProps> = ({
  lang,
  isOpen,
  onSelectConsent,
  onOpenPolicy,
}) => {
  if (!isOpen) return null;

  const t = COOKIE_BANNER_COPY[lang];

  return (
    <aside
      role="dialog"
      aria-live="polite"
      aria-label={t.title}
      className="fixed bottom-4 left-4 right-4 sm:left-6 sm:right-auto sm:bottom-6 sm:w-[348px] z-40 bg-[#FAF8F4] border border-[#D9D1C3] border-t-2 border-t-[#3A4F37] rounded-2xl p-4 sm:p-5 shadow-[0_14px_34px_rgba(30,37,31,0.14)]"
    >
      <div className="flex items-center justify-between gap-2">
        <div className="flex items-center gap-2">
          <Cookie className="w-4 h-4 text-[#3A4F37] shrink-0" />
          <h3 className="font-serif text-base font-semibold text-[#1E251F] leading-none">
            {t.title}
          </h3>
        </div>
        <button
          type="button"
          onClick={onOpenPolicy}
          className="text-[11px] font-medium text-[#5C645A] hover:text-[#3A4F37] underline underline-offset-2 transition-colors cursor-pointer"
        >
          {t.moreInfo}
        </button>
      </div>

      <p className="mt-2 text-xs text-[#4A5348] leading-relaxed">{t.message}</p>

      <div className="mt-3.5 grid grid-cols-2 gap-2">
        <button
          type="button"
          onClick={() => onSelectConsent('essential')}
          className="py-2 px-3 rounded-lg border border-[#D5CDBE] bg-[#F4F0E8] hover:bg-[#EAE4D7] text-[#2C352B] text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
        >
          {t.essentialOnly}
        </button>
        <button
          type="button"
          onClick={() => onSelectConsent('all')}
          className="py-2 px-3 rounded-lg bg-[#3A4F37] hover:bg-[#2E402B] text-[#FAF8F4] text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
        >
          {t.acceptAll}
        </button>
      </div>
    </aside>
  );
};
