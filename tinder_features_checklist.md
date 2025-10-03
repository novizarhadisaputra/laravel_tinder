# Tinder Feature Checklist

## Implementation Rules (enforced)

All newly implemented API code should follow these rules:

- Use FormRequest classes for validation and authorization (requests live in `app/Http/Requests`).
- Return API Resources (`JsonResource`) for consistent response shape (resources live in `app/Http/Resources`).
- Move model side-effects (e.g., creating matches after a swipe) into Observers (or Events + Listeners) in `app/Observers`.
- Use Policies for authorization where applicable (e.g., messaging, deleting photos).
- Emit Events for important domain actions (e.g., MatchCreated, MessageSent) so other systems (notifications, analytics) can subscribe.
- Write Feature/Unit tests for controller flows and important business logic.

Note: I updated existing controllers and added FormRequest, Resources, and a `SwipeObserver` — remaining features should follow the same pattern.

## User Onboarding
- [x] Multi-platform account creation (phone, email, Facebook, Google, Apple) (scaffolded: email register/login implemented; others to integrate)
- [x] Phone number verification with SMS OTP (server-side OTP request & verify API implemented; SMS provider stubbed)
- [ ] Photo upload guidance and cropping tools
- [ ] Age and gender selection
- [ ] Location permissions prompt and management
- [ ] Welcome tutorial covering swiping mechanics

## Profile Management
- [x] Profile photo gallery with reorder and delete options (basic Photo model and endpoints scaffolded; upload UI/server storage integration pending)
- [ ] Smart Photos auto-optimization toggle
- [ ] Bio and passions/interests editor
- [ ] Job title, company, school, and education fields
- [ ] Spotify and Instagram integration controls
- [ ] Anthem song selection and preview
- [ ] Lifestyle tags (drinking, smoking, pets, zodiac, etc.)
- [ ] Pronoun and sexuality fields with privacy settings
- [ ] Profile prompts/questions with customizable answers
- [ ] Photo upload guidance and cropping tools
- [ ] Age and gender selection
- [ ] Location permissions prompt and management
- [ ] Welcome tutorial covering swiping mechanics

## Profile Management
- [x] Profile photo gallery with reorder and delete options (basic Photo model and endpoints scaffolded; Spatie Media Library integration available)
- [ ] Smart Photos auto-optimization toggle
- [ ] Bio and passions/interests editor
- [ ] Job title, company, school, and education fields
- [ ] Spotify and Instagram integration controls
- [ ] Anthem song selection and preview
- [ ] Lifestyle tags (drinking, smoking, pets, zodiac, etc.)
- [ ] Pronoun and sexuality fields with privacy settings
- [ ] Profile prompts/questions with customizable answers

## Discovery & Matching
- [x] Swipe-based like/pass interactions (basic swipe endpoint and reciprocal match creation implemented)
- [ ] Rewind last swipe (Plus/Gold feature)
- [ ] Super Like with daily quota and upsell
- [ ] Match queue management
- [ ] Top Picks curated recommendations
- [ ] Explore hub with themed collections (e.g., festival mode)
- [ ] Boost and Super Boost purchase flows
- [ ] Distance, age range, and gender preference filters
- [ ] Smart Discovery algorithm toggles (e.g., Smart Photos)
- [ ] Priority Likes indicator (Platinum feature)

## Communication & Engagement
- [x] Match confirmation server-side creation (match row created on reciprocal likes)
- [x] In-app messaging (basic API)
- [ ] Message likes and emoji reactions
- [ ] Photo, GIF, and sticker sharing in chat
- [ ] Video chat (Face to Face) with consent checks
- [ ] Voice notes in chat
- [ ] Share My Date safety feature integration
- [ ] Safety prompts for suspicious messages
- [ ] Block, report, and unmatch actions within chat

## Subscriptions & Monetization
- [ ] Tinder Plus subscription management
- [ ] Tinder Gold subscription management
- [ ] Tinder Platinum subscription management
- [ ] À la carte Boost and Super Like purchases
- [ ] Weekly/monthly offers and discounts
- [ ] Paywall for Likes You grid (Gold/Platinum)
- [ ] Subscription upsell banners and modals
- [ ] Payment method management (credit card, Apple Pay, Google Pay)
- [ ] Subscription status screen with renewal date
- [ ] Purchase history and receipts

## Discovery Enhancements
- [ ] Passport location teleportation feature
- [ ] Festival Mode badge selection
- [ ] Vibes seasonal event participation
- [ ] Short-term events (e.g., Swipe Surge) notifications
- [ ] Daily swipe limit with upsell when exhausted
- [ ] Priority likes highlighting for subscribed users
- [ ] Recently Active filter and indicator

## Safety & Moderation
- [ ] Photo verification with selfie prompts
- [ ] Selfie verification badge display
- [ ] Identity verification for select markets
- [ ] AI-powered content moderation pipeline
- [ ] Traveler alert for LGBTQ+ users in unsafe regions
- [ ] Automated warning for offensive language
- [ ] Does This Bother You? reporting flow
- [ ] In-app safety center with resources
- [ ] Emergency assistance link (e.g., Noonlight in US)
- [ ] Content policy acceptance reminders

## Notifications & Emails
- [ ] Push notifications for new matches and messages
- [ ] Like notifications and weekly wrap-ups
- [ ] Email digests for inactive users
- [ ] Marketing campaign notifications
- [ ] Subscription renewal reminders
- [ ] Control center for notification preferences

## Settings & Preferences
- [ ] Account deletion and pause (Hide my profile)
- [ ] Data download and privacy controls
- [ ] Discovery preferences (show me on Tinder toggle)
- [ ] Language selection
- [ ] Dark mode support
- [ ] App sound and haptic feedback toggles
- [ ] Connected apps management (Spotify, Instagram)
- [ ] Blocked contacts list
- [ ] Data saver / low data usage mode
- [ ] Accessibility settings (text size, voiceover hints)

## Platform & Technical
- [ ] Offline mode messaging draft persistence
- [ ] Background location updates for Passport
- [ ] Deep link support (profiles, matches, promos)
- [ ] App version update prompts
- [ ] Analytics and event tracking instrumentation
- [ ] A/B testing framework hooks
- [ ] Localization/i18n coverage across features
- [ ] Quality of Service monitoring dashboards
- [ ] Crash reporting integration
- [ ] Feature flag management console

## Compliance & Legal
- [ ] Terms of Service and Privacy Policy acceptance
- [ ] GDPR/CCPA data rights workflows
- [ ] Age gating and underage user detection
- [ ] Consent logging for communications
- [ ] User content licensing acknowledgment
- [ ] Ad privacy and tracking transparency

## Customer Support
- [ ] Help center with categorized FAQs
- [ ] Contact support form with attachment option
- [ ] Account review request flow
- [ ] Refund request guidance
- [ ] Safety incident escalation form
- [ ] Automated chatbot for common issues

## Growth & Marketing
- [ ] Refer-a-friend program tracking
- [ ] App store rating prompts
- [ ] Social share cards for matches and experiences
- [ ] Blog and event announcement integration
- [ ] Onboarding experiments (video intros, interactive tutorials)

## Analytics & Insights
- [ ] Daily active user metrics dashboard
- [ ] Match conversion funnel tracking
- [ ] Subscription conversion analytics
- [ ] Churn prediction alerts
- [ ] Safety incident reporting metrics
- [ ] Experiment performance reporting
